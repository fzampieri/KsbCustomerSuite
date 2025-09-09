<?php 


class ServiceQuoteEstimateProcessor extends SqlTemplateProcessor
{
    public function __construct($paramsArray, $conn)
    {
        $id = $paramsArray??null;

        $this->id = $id;
       
        parent::__construct($paramsArray,$conn);
    }

    public function getTemplateName()
    {
        return 'sqelog';
    }

    public function getTableRowIdentifier()
    {
        return "visit";
    }

    protected function getDocumentIdentifier()
    {
        return $this->id;
    }

    protected function convertToPdf()
    {
        return false;
    }

    protected function includeImage()
    {
        return false;
    }

    protected function secondBodyRowsTable()
    {
        return false;
    }

    protected function cloneMultipleTables()
    {
        return false;
    }

    protected function postRender($templateProcessor, $header_info, $footer_info, $body_rows, $pump_rows)
    {

    }

    protected function getHeaderQuery()
    {
        //uncomment escape code once connecting to db
        $id_escaped = $this ->conn -> quote($this->id);

        // $id_escaped = $this->id;
        return " 
        select 
        convert(nvarchar(30),getdate(),101) as date_long, 
        ksb_id,
        kssc.estimate_num as quote_estimate,
        sum(case 
            when concepts = 'travel_to_reg' then days 
            else 0 
        end) +1 num_first_day_working,
        sum(case 
            when concepts = 'travel_to_reg' or concepts = 'lbr_reg' then days 
            else 0 
        end) num_last_day_working,
        sum(case 
            when concepts = 'travel_to_reg' or concepts = 'lbr_reg' then days 
            else 0 
        end) + 1 num_last_day,
        reason_for_visit,
        expenses_num_visits,
        expenses_reason,
        expenses,
        case 
            when poc is null or poc = ' ' then 'Customer' 
            else poc 
        end as contact_name,
        price as grand_total,
        case 
            when convert(time, getdate()) < '12:00:00' then 'morning'
            when convert(time,getdate()) between '12:00:00' and '17:00:01' then 'afternoon'
            else 'evening'
        end time_of_day,
        end_user as customer_name,
        location as ship_to_city,
        state_province as ship_to_state
        from KSB_SC_SQE_CONCEPT kssc
        left join sc_sqe_log sclog
        on kssc.estimate_num = sclog.estimate_num 
        where kssc.estimate_num = $id_escaped
        group by ksb_id, kssc.estimate_num, reason_for_visit, expenses_num_visits, expenses_reason, expenses,
        end_user, location, state_province, poc, price";

    }

    protected function getBodyRowsQuery()
    {
        $id_escaped = $this ->conn -> quote($this->id);
        // $id_escaped = $this->id;

        return " 
        select 
        num_visits as visit, 
        days as day,
        hours,
        case 
            when concepts = 'lbr_reg' then 'Supervision Services @ Regular Rate (Labor)'
            when concepts = 'lbr_ot' then 'Supervision Services @ Overtime Rate (Labor)'
            when concepts = 'lbr_prem' then 'Supervision Services @ Premium Rate (Labor)'
            when concepts = 'travel_to_reg' then 'Supervision Services @Regular Rate (Travel To)'
            when concepts = 'travel_to_ot' then 'Supervision Services @ Overtime Rate (Travel To)'
            when concepts = 'travel_to_prem' then 'Supervision Services @ Premium Rate (Travel To)'
            when concepts = 'travel_from_reg' then 'Supervision Services @ Regular Rate (Travel From)'
            when concepts = 'travel_from_ot' then 'Supervision Services @ Overtime Rate (Travel From)'
            when concepts = 'travel_from_prem' then 'Supervision Services @ Premium Rate (Travel From)'
            when concepts = 'rate_vib_equip' then 'Vibration Equipment Day One'
            when concepts = 'rate_vib_equip_2' then 'Vibration Equipment Additional Days'
            when concepts = 'rate_las_equip' then 'Laser Alignment Equipment Day One'
            when concepts = 'rate_las_equip_2' then 'Laser Alignment Equipment Additional Days'
        end as concept,
        total_hrs as total_hours,
        rates as rate,
        totals as total_cost
        from KSB_SC_SQE_CONCEPT
        where estimate_num = $id_escaped";
       
      
    }

    protected function getPumpRowsQuery()
    {
        return "select null as pump_seq";
    }

    protected function getFooterQuery()
    {
        $id_escaped = $this ->conn -> quote($this->id);

        return "
        select 
        case 
            when sfr.is_day_rate = 1 then concat(format(rate_reg, 'N2'), ' per day')
            else format(rate_reg, 'N2')
        end rate_reg,
        case 
            when sfr.is_day_rate = 1 then concat(format(rate_ot, 'N2'), ' per day')
            else format(rate_ot, 'N2')
        end rate_ot,
        case 
            when sfr.is_day_rate = 1 then concat(format(rate_prem, 'N2'), ' per day')
            else format(rate_prem, 'N2')
        end rate_prem,
        format(rate_holdover, 'N2')rate_holdover,
        case 
            when rate_per_diem = 0 then 'Included in Day Rate'
            else concat ('$', format(rate_per_diem, 'N2'), '/day')
        end rate_per_diem,
        case 
            when rate_mileage = 0 then 'Included in Travel Expense'
            else format(rate_mileage, 'N2')
        end rate_mileage,
        format(rate_vib_equip, 'N0') rate_vib_equip,
        format(rate_vib_equip_2, 'N0')rate_vib_equip_2,
        format(rate_las_equip, 'N0') rate_las_equip,
        format(rate_las_equip_2,'N0')rate_las_equip_2,
        case 
            when is_use_rates_only = 1 then 'Rates applicable to work performed in the US only'
            else 'Rates applicable to work performed outside USA only'
        end is_use_rates_only,
        sfr.rate_year [year],
        case 
            when sclog.rate_type like '%tech%' then 'Supervisory Field Service Technician Rates - DOMESTIC' 
            when sclog.rate_type like '%www%' then 'Supervisory Field Service Engineer Rates - Domestic Water & WasteWater'
            else concat('Supervisory Field Service Engineer Rates - ', upper(sclog.rate_type)) 
        end rate_type_long,
        concat(datename(month,effective_start_date),' ', day(effective_start_date), ', ', year(effective_start_date)) effective_start_date,
	    concat(datename(month,effective_end_date),' ', day(effective_end_date), ', ', year(effective_end_date)) effective_end_date
        from SC_SQE_Log sclog
        left join sc_fs_rates sfr 
        on sclog.rate_type = sfr.rate_type
        and sclog.rate_year = sfr.rate_year
        where estimate_num = $id_escaped ";

      

    }
}

?>