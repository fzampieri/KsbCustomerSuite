<?php 

class JobTimesheetReportProcessor extends SqlTemplateProcessor
{
    public function __construct($paramsArray, $conn)
    {
        $id = $paramsArray??null;
        $this->id = $id; 
        
        parent::__construct($paramsArray,$conn);
    }

    public function getTemplateName()
    {
        return 'timesheet';
    }

    public function getTableRowIdentifier()
    {
        return "day";
    }

    protected function getDocumentIdentifier()
    {
        return $this->id;
    }

    protected function convertToPdf()
    {
        return true;
    }

    protected function includeImage()
    {
        return true;
    }

    protected function secondBodyRowsTable()
    {
        return true;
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
        $id_escaped = $this->conn->quote($this->id);

        return"
        select
        concat(first_name,' ', last_name) FSE,
        concat(lower(first_name),'.',lower(last_name),'@ksb.com') FSE_Email,
        ktr.id,
		job_num,
		cust_name,
		[address],
		site_city city,
		site_state [state],
		contact_name,
		co_num
        from ksb_timesheet_reports ktr
        left join Joomla_employee_connection jec 
        on ktr.emp_num = jec.emp_num
        where ktr.id = $id_escaped
        ";
    }

    protected function getBodyRowsQuery()
    {
        $id_escaped = $this->conn->quote($this->id);

        return "
        select 
        case 
            when timesheet_seq = 0 then 'Sun'
            when timesheet_seq = 1 then 'Mon'
            when timesheet_seq = 2 then 'Tue'
            when timesheet_seq = 3 then 'Wed'
            when timesheet_seq = 4 then 'Thu'
            when timesheet_seq = 5 then 'Fri'
            when timesheet_seq = 6 then 'Sat'
        end [day],
        convert(nvarchar(10), trans_date, 101) [date],
        format(home_pto,'N2') home_pto,
		format(reg_hrs,'N2') reg_hrs,
		format(ot_hrs, 'N2') ot_hrs,
		format(prem_hrs, 'N2') prem_hrs,
		format(holdover_hrs,'N2') holdover_hrs,
		format(travel_hrs, 'N2') travel_hrs,
        format(travel_ot_prem, 'N2') travelotprem,
        format(total_hrs,'N2')total_hrs
        from KSB_timesheet_report_hours
        where timesheetId = $id_escaped
        ";

        
    }

    protected function getPumpRowsQuery()
    {
        $id_escaped = $this->conn->quote($this->id);

        return "
        select 
        pump_seq,
        pump_type,
        serial_num
        from ksb_timesheet_report_pumps 
        where timesheetId = $id_escaped
        ";
    }

    protected function getFooterQuery()
    {
        $id_escaped = $this->conn->quote($this->id);

        return "
        select 
        format(overall_hrs, 'N2') overall_hrs,
        [description],
        site_city city,
        convert(nvarchar(10), getdate(),101) [current_date],
        concat(jec.first_name, ' ' , jec.last_name) manager_name,
        case 
            when [image] = '' then null 
            else [image] 
        end cust_sig
        from ksb_timesheet_reports ktr
        left join Joomla_employee_connection jec
        on ktr.mngr_code = jec.joomla_user_id
		left join KSB_timesheet_report_pumps ktrp
		on ktrp.timesheetId = ktr.id
        where ktr.id =  $id_escaped
        ";
    }
}

?>