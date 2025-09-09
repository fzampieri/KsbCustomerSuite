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
class KsbComponentModelOrderStatus extends BaseDatabaseModel {

    /**
     * @var PDO
     */
    private $inforDb;

    public function __construct($config = array()) {
        $this->inforDb = getDb("ksbsyte9");
        parent::__construct($config);
    }

    public function getOrderItemsByOrderNumber($salespersonId, $orderNumber) {
        if (!$salespersonId) {
            $salespersonId = '%';
        }
        $stmt = $this->inforDb->prepare(self::ORDER_ITEMS_BY_ORDER_NUMBER_SQL);
        $stmt->execute([
            'salespersonId' => $salespersonId,
            'orderNumber' => $orderNumber,
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrderNumbers($salespersonId) {
        if (!$salespersonId) {
            $salespersonId = '%';
        }
        $stmt = $this->inforDb->prepare(self::ORDERS_SQL);
        $stmt->execute([
            'salespersonId' => $salespersonId,
        ]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        usort($results, function($a, $b) {
            return strnatcasecmp($a['KSB Rep #'], $b['KSB Rep #']);
        });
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

    const ORDER_ITEMS_BY_ORDER_NUMBER_SQL = "
SELECT DISTINCT
       b.[KSB Rep #] as [KSB Rep #],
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
    LEFT JOIN KSB_CORDERS_RCS b on a.co_num = b.[KSB Order #]
    JOIN co_mst on a.co_num = co_mst.co_num

where b.[KSB Rep #] like :salespersonId
    AND LTRIM(RTRIM(a.co_num)) = LTRIM(RTRIM(:orderNumber))
ORDER BY a.co_line
   ";

    const ORDERS_SQL = "
SELECT DISTINCT
       a.[KSB Rep #] as [KSB Rep #],
       a.[KSB Order #] as [KSB Order #],
       a.[Customer PO#] as [Customer PO #],
       format(a.[Order Date], 'd', 'en-us') as [Order Date],
       a.[Order Manager] as [Order Manager],
       a.[Credit Hold]  as [Credit Hold],
       a.Stopped as 'Stopped'
from KSB_CORDERS_RCS a
where
   a.[KSB Rep #] like :salespersonId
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
}
