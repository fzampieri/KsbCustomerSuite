<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

use Joomla\CMS\MVC\Model\BaseDatabaseModel;

defined('_JEXEC') or die;

JLoader::import('/helpers/ssmsDbo', JPATH_COMPONENT_ADMINISTRATOR);

/**
 * KsbComponent model.
 *
 * @package   KsbComponent
 * @since     1.0.0
 */
class KsbComponentModelOrderStatus2 extends BaseDatabaseModel {

    /**
     * @var PDO
     */
    private $inforDb;
    private \Illuminate\Database\Connection $inforCapsule;

    public function __construct($config = array()) {
        parent::__construct($config);
        $this->inforDb = getDb("ksbsyte9");
        $this->inforCapsule = getInforCapsuleConnection();
    }

    public function getOrderItems($orderNumber, $customerNumber) {
        $stmt = $this->inforDb->prepare(self::ORDER_ITEMS_BY_ORDER_NUMBER_SQL);
        $stmt->execute([
            'orderNumber' => $orderNumber,
            'customerNumber' => $customerNumber,
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrders($filterObj, $customerNumber) {
        $query = $this->inforCapsule->table("KSBX_CO_Header_Status_RICH")
            ->limit(30)
            ->whereRaw("LTRIM(RTRIM([Customer Num])) LIKE LTRIM(RTRIM(?))", [$customerNumber])
            ->orderByDesc("Order Date")
            ->orderByDesc("KSB Order Num");

        $ALLOWED_COLUMNS = ["Customer PO Num", "Ordered By", "Project Name", "Contact Name", "Order Manager",
            "KSB Order Num", "Customer Num", "Updated Status"];
        $ALLOWED_DATE_COLUMNS = ["Order Date", "Revised Delivery Date", "Expected Delivery Date"];
        foreach ($filterObj as $idx => $filterObjEntry) {
            $fieldName = $filterObjEntry["field"];
            $value = $filterObjEntry["value"];
            if (in_array($fieldName, $ALLOWED_DATE_COLUMNS)) {
                $query = $query->where($fieldName, $value);
            } elseif (in_array($fieldName, $ALLOWED_COLUMNS)) {
                $query = $query->where($fieldName, "LIKE", "%$value%");
            } else {
                throw new Exception("Invalid field name: $fieldName");
            }
        }
        $results = $query->get();
        return $results;
    }

    public function getSupremeServOrderItemsByOrderNumber($salespersonId, $orderNumber) {
        if (!$salespersonId) {
            throw new Exception("salespersonid required");
        }
        $stmt = $this->inforDb->prepare(self::SUPREMESERV_ORDER_ITEMS_BY_ORDER_NUMBER_SQL);
        $stmt->execute([
            'salespersonId' => $salespersonId,
            'orderNumber' => $orderNumber,
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSupremeServOrderNumbers($salespersonId) {
        if (!$salespersonId) {
            throw new Exception("salespersonid required");
        }
        $stmt = $this->inforDb->prepare(self::SUPREMESERV_ORDERS_SQL);
        $stmt->execute([
            'salespersonId' => $salespersonId,
        ]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        usort($results, function($a, $b) {
            return strnatcasecmp($a['KSB Affil #'], $b['KSB Affil #']);
        });
        return $results;
    }

    public function getAutoCompleteOrderSearch($search, $customerNumber) {
        $stmt = $this->inforDb->prepare(self::AUTOCOMPLETE_ORDER_SEARCH_SQL);
        $stmt->execute([$search, $search, $search, $search, $search, $search, $search, $search, $search, $customerNumber]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    const ORDER_ITEMS_BY_ORDER_NUMBER_SQL = "
SELECT TOP 500 * FROM [ksbsyte9].[dbo].[KSBX_CO_Line_Status_RICH]
WHERE LTRIM(RTRIM([KSB Order Num])) = LTRIM(RTRIM(:orderNumber)) 
    AND LTRIM(RTRIM([Customer Num])) LIKE LTRIM(RTRIM(:customerNumber))
   ";

    const SUPREMESERV_ORDER_ITEMS_BY_ORDER_NUMBER_SQL = "
SELECT DISTINCT
       b.[KSB Affil #] as [KSB Affil #],
       b.[KSB Order #] as [KSB Order #],
       a.co_line as [KSB Order Line #],
       b.[Customer PO#] as [Customer PO #],
       format(b.[Order Date], 'd', 'en-us') as [Order Date],
       format(a.due_date, 'd', 'en-us')  as [Due Date],
       format(a.promise_date, 'd', 'en-us') as [Revised Due Date],
       CAST(ROUND(a.qty_ordered, 2) as decimal(18, 2)) as [Qty Ordered],
       format(a.ship_date, 'd', 'en-us') as [Last Ship Date],
       --last_ship_date.last_ship_date, -- last ship date
       CAST(ROUND(a.qty_shipped, 2) as decimal(18, 2)) as [Qty Shipped to Date],
       a.description as Description,
       b.[Order Manager] as [Order Manager],
       case
           when a.ship_date is null then ' '
           when a.ship_date is not null then
               (coalesce (uf_frt1,'') + ' ' + coalesce (co_mst.uf_frt2,'' )+ ' ' + coalesce (co_mst.uf_frt3,'')+ ' ' + coalesce (co_mst.uf_frt4,'') + ' ' + coalesce (co_mst.uf_frt5,'')+ ' '
                   + coalesce (uf_frt10,'') + ' ' + coalesce (co_mst.uf_frt9,'')+ ' ' + coalesce(co_mst.uf_frt8,'') + ' ' + coalesce(co_mst.uf_frt7,'') + ' ' + coalesce (co_mst.uf_frt6,''))
           end
           as [All Shipping Information],
       b.[Credit Hold]  as [Credit Hold],
       b.Stopped as 'Stopped'
from coitem_mst a
    LEFT JOIN ksb_COrders_Sserv b on a.co_num = b.[KSB Order #]
    JOIN co_mst on a.co_num = co_mst.co_num

where b.[KSB Affil #] like :salespersonId
    AND LTRIM(RTRIM(a.co_num)) = LTRIM(RTRIM(:orderNumber))
ORDER BY a.co_line
   ";

    const SUPREMESERV_ORDERS_SQL = "
SELECT DISTINCT
    a.[KSB Affil #] as [KSB Affil #],
    a.[KSB Order #] as [KSB Order #],
    a.[Customer PO#] as [Customer PO #],
    format(a.[Order Date], 'd', 'en-us') as [Order Date],
    a.[Order Manager] as [Order Manager],
    a.[Credit Hold]  as [Credit Hold],
    a.Stopped as 'Stopped'
FROM ksb_COrders_Sserv a
WHERE a.[KSB Affil #] like :salespersonId
    ";

    const AUTOCOMPLETE_ORDER_SEARCH_SQL = "
SELECT DISTINCT TOP 10 
    CASE 
        WHEN LOWER(LTRIM(RTRIM([KSB Order Num]))) LIKE LOWER(LTRIM(RTRIM(?))) + '%' THEN LTRIM(RTRIM([KSB Order Num]))
        WHEN LOWER(LTRIM(RTRIM([Customer PO Num]))) LIKE LOWER(LTRIM(RTRIM(?))) + '%' THEN LTRIM(RTRIM([Customer PO Num]))
        WHEN LOWER(LTRIM(RTRIM([Contact Name]))) LIKE LOWER(LTRIM(RTRIM(?))) + '%' THEN LTRIM(RTRIM([Contact Name]))
        WHEN LOWER(LTRIM(RTRIM([Ordered By]))) LIKE LOWER(LTRIM(RTRIM(?))) + '%' THEN LTRIM(RTRIM([Ordered By]))
        ELSE LTRIM(RTRIM([Order Manager]))
    END as [OrderNumber]
FROM [KSBX_CO_Header_Status_RICH]
WHERE (LOWER(LTRIM(RTRIM([KSB Order Num]))) LIKE LOWER(LTRIM(RTRIM(?))) + '%'
    OR LOWER(LTRIM(RTRIM([Customer PO Num]))) LIKE LOWER(LTRIM(RTRIM(?))) + '%'
    OR LOWER(LTRIM(RTRIM([Ordered By]))) LIKE LOWER(LTRIM(RTRIM(?))) + '%'
    OR LOWER(LTRIM(RTRIM([Contact Name]))) LIKE LOWER(LTRIM(RTRIM(?))) + '%'
    OR LOWER(LTRIM(RTRIM([Order Manager]))) LIKE LOWER(LTRIM(RTRIM(?))) + '%')
    AND LOWER(LTRIM(RTRIM([Customer Num]))) LIKE LOWER(LTRIM(RTRIM(?)))
ORDER BY [OrderNumber]
    ";
}
