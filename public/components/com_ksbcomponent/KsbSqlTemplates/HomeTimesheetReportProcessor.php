<?php 

class HomeTimesheetReportProcessor extends SqlTemplateProcessor
{
    public function __construct($paramsArray, $conn)
    {
        $id = $paramsArray??null;

        $this->id = $id;

        parent::__construct($paramsArray, $conn);
    }

    public function getTemplateName()
    {
        return 'hometimesheet';
    }

    public function getTableRowIdentifier()
    {
        return 'day';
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
        return false;
    }

    protected function postRender($templateProcessor, $header_info, $footer_info, $body_rows,$pump_rows)
    {

    }

    protected function getHeaderQuery()
    {
        $id_escaped = $this->conn->quote($this->id);

        return "
        select
        concat(first_name,' ', last_name) FSE,
        concat(lower(first_name),'.',lower(last_name),'@ksb.com') FSE_Email,
        ktr.id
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
        format(fsr, 'N2')fsr,
        format(tsr_er, 'N2') tsr_er,
        format(cust_support,'N2') cust_support,
        format(job_prep,'N2') job_prep,
        format(training,'N2')training,
        format(pto,'N2')pto,
        format(other,'N2')other,
        format(total_hrs,'N2')total_hrs
        from KSB_timesheet_report_hours
        where timesheetId = $id_escaped
        ";
    }

    protected function getPumpRowsQuery()
    {
        return "select null as pump_seq";
    }

    protected function getFooterQuery()
    {
        $id_escaped = $this->conn->quote($this->id);
        return "
        select 
        format(overall_hrs, 'N2') overall_hrs,
        [description],
        'Richmond' city,
        convert(nvarchar(10), getdate(),101) [current_date],
        concat(jec.first_name, ' ' , jec.last_name) manager_name,
        ktr.emp_name cust_sig
        from ksb_timesheet_reports ktr
        left join Joomla_employee_connection jec
        on ktr.mngr_code = jec.joomla_user_id
        where ktr.id = $id_escaped
        ";
    }
}

?>