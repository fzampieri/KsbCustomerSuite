function printButton(cell, formatterParams, onRendered)
{
    var status = cell.getData().line_stat;
    var isScheduled = cell.getData().isScheduled;

    let script = 'Schedule Job';

    if(status === "Complete")
    {
        script = 'View Job';
    }
    else if(isScheduled == 1)
    {
        script = 'Edit Schedule';
    }
    return "<button>"+script+"</button>";
}

function edit(e,cell,scheduledUrl, createEventUrl)
{
    const id = cell.getData().co_num;
    const line = cell.getData().co_line;

    var status = cell.getData().line_stat;
    var isScheduled = cell.getData().scheduled;
    var alias = id+'-'+line+'-100';

    if(status === "Complete" || isScheduled ==1)
    {
        window.location.href= scheduledUrl + alias;
    }
    else 
    {
        window.location.href = createEventUrl;
    }
}

function date_accessor(value, data, type, params, column)
{
    var date = new Date(Date.parse(value));
    return date;
}

function float_accessor(value, data, type, params, column)
{
    return Number(value);
}

function exportTable(tableName, table)
{
    const d = new Date();
    const filename = `${tableName}_${d.getFullYear()}-${d.getMonth()}-${d.getHours()}-${d.getMinutes()}-${d.getSeconds()}.xlsx`;

    table.download("xlsx", filename, {sheetName:tableName});
}