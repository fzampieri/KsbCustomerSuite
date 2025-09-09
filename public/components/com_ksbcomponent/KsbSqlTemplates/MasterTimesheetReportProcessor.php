<?php 



class MasterTimesheetReportProcessor extends SqlTemplateProcessor
{
    public function __construct($paramsArray, $conn)
    {
      
        $id = $paramsArray[0]??null;
        $date = $paramsArray[1]??null;
        $this->id = $id;         
        $this->date = $date;
        parent::__construct($paramsArray,$conn);
    }

    public function getTemplateName()
    {
        return 'mastertimesheet';
    }

    public function getTableRowIdentifier()
    {
        return "emp_name";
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
        return false;
    }

    protected function secondBodyRowsTable()
    {
        return false;
    }

    protected function cloneMultipleTables()
    {
        return true;
    }
    protected function postRender($templateProcessor, $header_info, $footer_info, $body_rows, $pump_rows)
    {

    }

    protected function getHeaderQuery()
    {
        $id_escaped = $this->conn->quote($this->id);
        $date_escaped = $this->conn->quote($this->date);

        // return"
        // select
        // concat(first_name,' ', last_name) FSE,
        // concat(lower(first_name),'.',lower(last_name),'@ksbinc.com') FSE_Email,
        // ktr.id,
		// --job_num,
		// cust_name,
		// [address],
		// site_city city,
		// site_state [state],
		// contact_name,
		// co_num
        // from ksb_timesheet_reports ktr
        // left join Joomla_employee_connection jec 
        // on ktr.emp_num = jec.emp_num
        // where ktr.id = 182
        // ";

        return "
        select
        'header' header 
        from ksb_timesheet_reports ktr
        left join Joomla_employee_connection jec 
        on ktr.emp_num = jec.emp_num
		left join KSB_timesheet_report_hours ktrh
		on ktr.id = ktrh.timesheetId 
		and timesheet_seq  = 0
        where ktr.id = 255
        ";
    }

    protected function getBodyRowsQuery()
    {
        $id_escaped = $this->conn->quote($this->id);
        $date_escaped = $this->conn->quote($this->date);

        return "
        EXECUTE [dbo].[downloadMasterTimesheet]
            @week_number = $id_escaped,
            @is_detailed = 0,
            @current_day_week = $date_escaped
            ";
    }

    protected function getPumpRowsQuery()
    {
        $id_escaped = $this->conn->quote($this->id);
        $date_escaped = $this->conn->quote($this->date);

        return "
        EXECUTE [dbo].[downloadMasterTimesheet]
            @week_number = $id_escaped,
			@is_detailed = 1,
            @current_day_week = $date_escaped
            ";
    }

    protected function getFooterQuery()
    {
        $id_escaped = $this->conn->quote($this->id);

        return "
        select 
        'footer' footer
        from ksb_timesheet_reports ktr
        left join Joomla_employee_connection jec
        on ktr.mngr_code = jec.joomla_user_id
		left join KSB_timesheet_report_pumps ktrp
		on ktrp.timesheetId = ktr.id
        where ktr.id = 255
        ";
    }
}

?>