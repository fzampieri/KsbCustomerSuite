<?php 

// JLoader:: import('/helpers/utils', JPATH_COMPONENT_ADMINISTRATOR);
JLoader:: import('/ServiceQuoteEstimateProcessor', __DIR__);
JLoader:: import('/HomeTimesheetReportProcessor', __DIR__);
JLoader:: import('/JobTimesheetReportProcessor', __DIR__);
JLoader:: import('/MasterTimesheetReportProcessor', __DIR__);
JLoader:: import('/helpers/ssmsDbo',JPATH_COMPONENT_ADMINISTRATOR);


use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;
use PhpOffice\PhpWord\TemplateProcessor;


function getTemplateProcessor($identifier, $templateType, $useTestDb = false)
{
        
        if($useTestDb)
        {
            $database = "Syte9-Test";
        }
        else
        {
            $database = "ksbsyte9";
        }
    
        $conn = getDb($database);
    
    
        switch($templateType)
        {
            case 'sqelog':
                return new ServiceQuoteEstimateProcessor($identifier, $conn);
            case 'hometimesheet':
                return new HomeTimesheetReportProcessor($identifier, $conn);
            case 'jobtimesheet':
                return new JobTimesheetReportProcessor($identifier, $conn);
            case 'mastertimesheet':
                return new MasterTimesheetReportProcessor($identifier, $conn);
        }
    
        throw new Exception("KSBSqlTemplateProcessor type $templateType not implemented");
    
}


abstract class SqlTemplateProcessor
{
    const DOCX_RETURN_CHAR = "</w:t><w:br/><w:t xml:space=\"preserve\">";
    protected $conn;

    function __construct($identifier, $conn)
    {
        $this->identifier = $identifier;
        $this->conn = $conn;
        $this->debugging = false;
    }

    abstract public function getTemplateName();

    abstract protected function getDocumentIdentifier();

    abstract protected function getHeaderQuery();

    abstract protected function getBodyRowsQuery();

    abstract protected function getPumpRowsQuery();

    abstract protected function getFooterQuery();

    abstract protected function convertToPdf();

    abstract protected function includeImage();

    abstract protected function secondBodyRowsTable();

    abstract protected function cloneMultipleTables();
    
    protected function preprocessBodyRowField($fieldName, $fieldValue)
    {
        $fieldValue = htmlspecialchars($fieldValue);
        $fieldValue = str_replace("\n", self::DOCX_RETURN_CHAR,$fieldValue);

        //prepend notes with an extra break for nicer spacing
        if($fieldName == 'notes' && $fieldValue){
            $fieldValue = self::DOCX_RETURN_CHAR . $fieldValue;
        }

        return $fieldValue;
    }

    protected function preprocessBodyRows($body_rows){
        foreach($body_rows as $rowNum=>$row){
            foreach($row as $fieldName=>$fieldValue)
            $body_rows[$rowNum][$fieldName] = $this->preprocessBodyRowField($fieldName, $fieldValue);
        }
        return $body_rows;
    }

    protected function preprocessHeader($header_info){
        foreach($header_info as $field=>$value){
            $header_info[$field] = htmlspecialchars($value);
            $header_info[$field] = str_replace("\n", self::DOCX_RETURN_CHAR, $header_info[$field]);
        }
        return $header_info;
    }

    protected function preprocessFooter($footer_info){
        foreach($footer_info as $field=>$value){
            $footer_info[$field] = htmlspecialchars($value);
            $footer_info[$field] = str_replace("\n", self::DOCX_RETURN_CHAR,$footer_info[$field]);
        }
        return $footer_info;
    }

    protected function postRender($templateProcessor, $header_info, $footer_info, $body_rows, $pump_rows) { return;}

    private function loadImage($imageField, $templateProcessor,$imageName, $search_param)
    {
        if(!empty($imageField))
        {
            $imageData = base64_decode($imageField);
            $imageFileName = "{$imageName}_image.png";
            $path = dirname(__DIR__) . DIRECTORY_SEPARATOR . $imageFileName;
            file_put_contents($path, $imageData);
            $templateProcessor->setImageValue($search_param, array('path' => $path, "width" => "300px", "height" => "100px"));
            unlink($path);
        }

    }

    private function loadSecondBodyRowTable($search_param, $fields_array, $templateProcessor)
    {
        $templateProcessor->cloneRowAndSetValues($search_param, $fields_array, $templateProcessor);
    }

    private function createClonedTableHeaderData($dataArray)
    {
        $tableHeaderData = array();
        foreach($dataArray as $key => $val)
        {
            $counter = $key + 1;
            $tempArray = array(
                "timesheetId#".$counter => $val[0]['timesheetId'], 
                "emp_name_d#".$counter => $val[0]['emp_name_d'], 
                "job_num#".$counter => $val[0]['job_num'],
                "site#".$counter => $val[0]['site'],
                "reason#". $counter => $val[0]['reason'],
                "col_title_1#". $counter => $val[0]['col_title_1'],
                "col_title_2#". $counter => $val[0]['col_title_2'],
                "col_title_3#". $counter => $val[0]['col_title_3'],
                "col_title_4#". $counter => $val[0]['col_title_4'],
                "col_title_5#". $counter => $val[0]['col_title_5'],
                "col_title_6#". $counter => $val[0]['col_title_6'],
                "overall_hrs#". $counter => $val[0]['overall_hrs'],
                "total_reg_hrs#". $counter => $val[0]['total_reg_hrs'],
                "total_ot_hrs#". $counter => $val[0]['total_ot_hrs'],
                "total_prem_hrs#". $counter => $val[0]['total_prem_hrs'],
                "overall_hrs#". $counter => $val[0]['overall_hrs']
            );
            $tableHeaderData[$key] = $tempArray;
        }

        return $tableHeaderData;
    }

    private function createClonedTableBodyData($dataArray)
    {
        $body_data = array();
        foreach($dataArray as $key => $val)
        {
            //get each array
            //change the name of each subarray to have #1 attached
            $counter = $key + 1;
            $tempBodyArray = array();
            foreach($val as $keyName => $value)
            {
                
                $tempArray = array(
                    "day#".$counter => $value['day'],
                    "trans_date#".$counter => $value['trans_date'],
                    "holiday_fsr#".$counter =>$value['holiday_fsr'],
                    "reg_tsr#".$counter =>$value['reg_tsr'],
                    "ot_cust#".$counter =>$value['ot_cust'],
                    "prem_job#".$counter =>$value['prem_job'],
                    "holdover_training#".$counter=>$value['holdover_training'],
                    "travel_pto#".$counter=>$value['travel_pto'],
                    "total_hrs#".$counter=>$value['total_hrs'],
                    "reg_hrs#".$counter=>$value['reg_hrs'],
                    "ot_hrs#".$counter=>$value['ot_hrs'],
                    "prem_hrs#".$counter=>$value['prem_hrs']
                );

                $tempBodyArray[$keyName] = $tempArray;
            }

            $body_data[$key] = $tempBodyArray;
        }
        return $body_data;
    }

    private function loadClonedTables($detailedDataArray, $templateProcessor)
    {
        $timesheetArrays1 = array_chunk($detailedDataArray, 7, false);
            //grab just the table header data and put into a separate array
        $tableHeaderData = $this->createClonedTableHeaderData($timesheetArrays1);
        $body_data = $this->createClonedTableBodyData($timesheetArrays1);

        $templateProcessor->cloneBlock('timesheetIdBlock', count($tableHeaderData), true, true);

        foreach($tableHeaderData as $key => $val)
        {
            $templateProcessor->setValues($tableHeaderData[$key]);
            $templateProcessor->cloneRowAndSetValues("day#".$key+1,$body_data[$key]);
        }
    }

    private function formatSubTemplateHeaderFooterData($dataArray, $counter)
    {
        $tempArray= array();

        foreach($dataArray as $key => $val)
        {
            $tempArray += [$key.'#'.$counter => $val];
        }

        return $tempArray;
    }

    private function formatSubTemplateBodyData($dataArray,$counter)
    {
        $bodyDataArray = array();
        foreach($dataArray as $key => $val)
        {
            $tempArray = array();
            foreach($val as $keyName => $value)
            {
                $tempArray += [$keyName. "#". $counter =>$value];
            }

            $bodyDataArray[$key] = $tempArray;
        }

        return $bodyDataArray;
    }

    private function loadSubTemplateTimesheetData($templateName, $detailedDataArray, $templateProcessor, $templateBlockName, $homeTimesheetTemplate = 0)
    {
        $timesheetArrays1 = array_chunk($detailedDataArray, 7, false);
        //grab all the timesheetIds for jobSites
        $timesheetIdsArray = array();

        foreach($timesheetArrays1 as $key => $val)
        {           
            if($val[0]['ishomeoffice'] == $homeTimesheetTemplate)
            {
                array_push($timesheetIdsArray, $val[0]['timesheetId']);
            }
            
        }
        //clone block for the count of jobSites array
        $templateProcessor->cloneBlock($templateBlockName, count($timesheetIdsArray), true, true);
        //iterate through ids array
        //call below lines of code to set values for each block
        $counter = 1;
        foreach($timesheetIdsArray as $keyName => $value)
        {
            $subTemplateProcessor = getTemplateProcessor($value, $templateName, false);
            $sub_header_info = $this->conn->query($subTemplateProcessor->getHeaderQuery())->fetch(SQLSRV_FETCH_ASSOC);
            $sub_footer_info = $this->conn->query($subTemplateProcessor->getFooterQuery())->fetch(SQLSRV_FETCH_ASSOC);
            $sub_pump_info = $this->conn->query($subTemplateProcessor->getPumpRowsQuery())->fetchAll(SQLSRV_FETCH_ASSOC);
            $sub_body_info = $this->conn->query($subTemplateProcessor->getBodyRowsQuery())->fetchAll(SQLSRV_FETCH_ASSOC);

            $sub_header_info = $this->preprocessHeader($sub_header_info);
            $sub_footer_info = $this->preprocessFooter($sub_footer_info);
            $sub_pump_info = $this->preprocessBodyRows($sub_pump_info);
            $sub_body_info = $this->preprocessBodyRows($sub_body_info);
            
            $tempHeaderArray= $this->formatSubTemplateHeaderFooterData($sub_header_info, $counter);
            $tempFooterArray = $this->formatSubTemplateHeaderFooterData($sub_footer_info, $counter);
            $tempPumpRows = $this->formatSubTemplateBodyData($sub_pump_info,$counter);
            $tempBodyRows = $this->formatSubTemplateBodyData($sub_body_info,$counter);

            if($subTemplateProcessor->includeImage())
            {
                $search_param = 'cust_sig#'.$counter;
                $this->loadImage($tempFooterArray['cust_sig#'.$counter], $templateProcessor,$value, $search_param);
            }

            if($subTemplateProcessor->secondBodyRowsTable())
            {
                $this->loadSecondBodyRowTable('pump_seq#'.$counter, $tempPumpRows, $templateProcessor);
            }
            //set the values of the header with the tempArray
            $templateProcessor->setValues($tempHeaderArray);
            $templateProcessor->setValues($tempFooterArray);
            $templateProcessor->cloneRowAndSetValues($subTemplateProcessor->getTableRowIdentifier()."#".$counter,$tempBodyRows);

            
            $counter ++;
        }

    }

    public function debugOn(){
        $this->debugging = true;
    }

    public final function generateToFile()
    {
        $header_info = $this->conn->query($this->getHeaderQuery())->fetch(SQLSRV_FETCH_ASSOC);
        $footer_info = $this->conn->query($this->getFooterQuery())->fetch(SQLSRV_FETCH_ASSOC);
        $body_rows = $this->conn->query($this->getBodyRowsQuery())->fetchAll(SQLSRV_FETCH_ASSOC);
        $pump_rows = $this->conn->query($this->getPumpRowsQuery())->fetchAll(SQLSRV_FETCH_ASSOC);

        if(empty($body_rows) || empty($footer_info) || empty($header_info)){
            $msg = "";
            if($this->debugging) {
                $msg = "<br/> Header empty: ". empty($header_info) . " Footer empty: " . empty($footer_info) . " Body empty: " . empty($body_rows);
            }
            throw new Exception("Order number not found" . $msg);
        }

        $header_info = $this->preprocessHeader($header_info);
        $footer_info = $this->preprocessFooter($footer_info);
        $body_rows = $this->preprocessBodyRows($body_rows);
        $pump_rows = $this->preprocessBodyRows($pump_rows);
      

        if($this->debugging){

            $timesheetId = 255;
          
                // $jobTemplateProcessor = getTemplateProcessor($timesheetId, 'jobtimesheet', false);
                // $job_header_info = $this->conn->query($jobTemplateProcessor->getHeaderQuery())->fetch(SQLSRV_FETCH_ASSOC);
                // $sub_pump_info = $this->conn->query($jobTemplateProcessor->getPumpRowsQuery())->fetchAll(SQLSRV_FETCH_ASSOC);

            //     $tempPumpRows = $this->formatSubTemplateBodyData($sub_pump_info,$counter);

            //     print_r($sub_pump_info);
            //     echo("<br></br>");

            //     print_r($tempPumpRows);
            var_dump($header_info);
            // var_dump($this->date);
            // var_dump($footer_info);
            // var_dump($body_rows);
            // var_dump($pump_rows);
            // var_dump($job_header_info);
            exit();
        }

        try{
            $templateProcessor = new TemplateProcessor(__DIR__ . "/../templates/{$this->getTemplateName()}.docx");
        }catch (CopyFileException $e){
            echo "An error occurred";
            return false;
        }catch (CreateTemporaryFileException $e){
            echo "An error occurred";
            return false;
        }

        //add to method within each template and call the method to setup the template
        //specific to job timesheet

        if($this->includeImage())
        {
            $this->loadImage($footer_info['cust_sig'], $templateProcessor,$this->getDocumentIdentifier(),'cust_sig');
        }

        if($this->secondBodyRowsTable())
        {
            $this->loadSecondBodyRowTable('pump_seq', $pump_rows, $templateProcessor);
        }

       
        //common to all templates
        $templateProcessor->setValues($header_info);
        $templateProcessor->setValues($footer_info);
        $templateProcessor->cloneRowAndSetValues($this->getTableRowIdentifier(),$body_rows);

        if($this->cloneMultipleTables())
        {
           $this->loadClonedTables($pump_rows, $templateProcessor);     
           $this->loadSubTemplateTimesheetData('jobtimesheet',$pump_rows, $templateProcessor,'timesheetFullReport',0);     
           $this->loadSubTemplateTimesheetData('hometimesheet',$pump_rows,$templateProcessor,'timesheetFullReportHome',1);  
        }        

        $this->postRender($templateProcessor, $header_info, $footer_info, $body_rows, $pump_rows);

        $fileName = "{$this->getDocumentIdentifier()}_{$this->getTemplateName()}.docx";
        $filePath = sys_get_temp_dir() . '/' . $fileName;
        $templateProcessor->saveAs($filePath);

        // if($this->convertToPdf()){
        //     $pdfFilePath = convertWordToPdf($filePath);
        //     if(file_exists($pdfFilePath)){
        //         unlink($filePath);
        //         $filePath = $pdfFilePath;
        //     } else {
        //         error_log("KsbSqlTemplateProcessor could not convert to .pdf. Making .docx instead");
        //     }
        // }
        return $filePath;

        // return "in generate file";

        
    }
}
?>
