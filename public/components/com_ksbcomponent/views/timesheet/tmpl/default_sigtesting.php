
<script src="chrome-extension://dhcpobccjkdnmibckgpejmbpmpembgco/SigPlusExtLiteWrapper.js"></script>


<h2><b><font color="blue">Simple Javascript Signature Demo</font></b></h2>
<DIV>
<table border=1 cellpadding="0">
   <tr><td>   
    <canvas id ="cnv" name="cnv" width="300" height="60">
   </td></tr>
</table>
</DIV>

<FORM  action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=servicequoteestimate');?>" id=admin_form method=get name=admin_form>

<p>


    <INPUT id=SignBtn name=SignBtn type=button value=Sign onclick=OnSign()>&nbsp;&nbsp;&nbsp;&nbsp;

</p>

</FORM>

<?php 
$imgData = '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';
use Joomla\CMS\Factory;

function getValueByFieldName($fields, $field_name, $rawvalue = 1)
    {
        foreach($fields as $field)
        {
            if($field->name==$field_name)
            {
                if(is_array($field->rawvalue))
                {
                    if($rawvalue)
                    {
                        return $field->rawvalue[0];
                    }
                    else
                    {
                        return $field->value;
                    }
                    
                }
                else
                {
                    if($rawvalue)
                    {
                        return $field->rawvalue;
                    }
                    else
                    {
                        return $field->value;
                    }
                    
                }
                break;

                
            }
        }

    }
?>

<!-- <img src="data:image/png;base64,<?php echo $imgData;?>" /> -->

<SCRIPT LANGUAGE=Javascript>

async function OnSign() {
//SigPlus1.TabletState = 1; //Turns tablet on
var canvasObj = document.getElementById('cnv');
canvasObj.getContext('2d').clearRect(0,0,canvasObj.width, canvasObj.height);
imgWidth = canvasObj.width;
imgHeight = canvasObj.height;

let sign = Topaz.SignatureCaptureWindow.Sign;

await sign.StartSign(false,1,0,"");

var ctx = document.getElementById('cnv').getContext('2d');
    if(await sign.IsSigned())
    {
        let imgData = await sign.GetSignatureImage();
        console.log(imgData);
        var img = new Image();
        img.onload = function()
        {
            ctx.drawImage(img,0,0,imgWidth,imgHeight);
        }
        img.src = "data:image/png;base64," + imgData;
    }
}

</SCRIPT>