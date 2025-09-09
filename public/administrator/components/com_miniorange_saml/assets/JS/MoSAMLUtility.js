jQuery(document).ready(function() {
    jQuery(".standard").click(function() {
        jQuery("#licensing_plnas_id").tab("show");
        add_css_tab("#licensing_plnas_id");
    });
});


function show_proxy_form() {
    jQuery("#submit_proxy").show();
    jQuery("#cum_pro").hide();
    jQuery("#sp_proxy_setup").hide();
}
function hide_proxy_form() {
    jQuery("#submit_proxy").hide();
    jQuery("#cum_pro").show();
    jQuery("#sp_proxy_setup").show();
}

function copyToClipboard(element) {
    jQuery(".selected-text").removeClass("selected-text");
    var temp = jQuery("<input>");
    jQuery("body").append(temp);
    jQuery(element).addClass("selected-text");
    temp.val(jQuery(element).text().trim()).select();
    document.execCommand("copy");
    temp.remove();
}
jQuery(window).click(function (e) {
    if (e.target.className === undefined || e.target.className.indexOf("mo_copy") === -1)
        jQuery(".selected-text").removeClass("selected-text");
});


jQuery(document).ready(function () {
    var basepath = window.location.href;
    basepath = basepath.substr(0, basepath.indexOf('administrator')) + 'plugins/authentication/miniorangesaml/';
    jQuery('.site-url').text(basepath);

    jQuery(".premium").click(function () {
        jQuery("#licensing_plnas_id").tab("show");
   
        add_css_tab("#licensing_plnas_id");
    });
});

var homepath = window.location.href;
var homepath = homepath.substr(0, homepath.indexOf('administrator'));
basepath = homepath + 'plugins/authentication/miniorangesaml/';

jQuery(document).ready(function (){
    jQuery('#cert-link').attr('href', basepath + 'saml2/cert/sp-certificate.crt');
    jQuery('#metadata-link').attr('href', homepath + '?morequest=metadata');
});

jQuery(document).ready(function () {
    jQuery('.premium').click(function () {
        jQuery('.nav-tabs a[href="#attrib-licensing_plans"]').tab('show');
    });

    jQuery('#cerificate_information').click(function(e)
    {
        e.preventDefault();
        jQuery('#mo_saml_gen_cert_info').slideToggle('fast');
    });

    jQuery('#upload_metadata_file').click(function(){
        var file = document.getElementById("metadata_uploaded_file");
        if(file.files.length != 0 ){
            jQuery('#IDP_meatadata_form').submit();
        } else {
            alert("Please upload the metadata file");
            jQuery('#metadata_uploaded_file').attr('required','true');
            jQuery('#metadata_url').attr('required','false');
        }
       
    });

    jQuery('#fetch_metadata').click(function(){
        var url = jQuery("#metadata_url").val();
        if(url!='')
        {
            jQuery('#IDP_meatadata_form').submit(); 
        }
        else{
            alert("Please enter the metadata URL");
            jQuery('#metadata_url').attr('required','true');
            jQuery('#metadata_uplodaed_file').attr('required','false');
        }
        
    });

    jQuery("#idpguide").on("change", function() {
        var selectedIdp =  jQuery(this).find("option:selected").val();
        window.open(selectedIdp,"_blank");
    });
});
function showmodal(){
    jQuery('#account_setup_modal').css("display","block");
}
function hidemodal(){
    jQuery('#account_setup_modal').css("display","none");
}
function remove_license_key() {
    jQuery("#saml-sp-key-form").submit();
}

var url = "https://login.xecurify.com/moas/login?redirectUrl=https://login.xecurify.com/moas/admin/customer/viewlicensekeys";

function click_to_view_lkey() {
    window.open(url, "_blank");
}

function cancel_form() {
    jQuery("#mo_saml_cancel_form").submit();
}

function showTestWindow() {
    var testconfigurl = window.location.href;
    testconfigurl = testconfigurl.substr(0,testconfigurl.indexOf("administrator")) + "?morequest=sso&q=test_config";
    var myWindow = window.open(testconfigurl, "TEST SAML IDP", "scrollbars=1 width=800, height=600");
}

function show_metadata_form() {
    jQuery("#upload_metadata_form").show();
    jQuery("#idpdata").hide();

}

function hide_metadata_form() {
    jQuery("#upload_metadata_form").hide();
    jQuery("#idpdata").show();
}

function show_import_export() {
    jQuery("#import_export_form").show();
    jQuery("#idpdata").hide();
    jQuery("#tabhead").hide();
}

function hide_import_export_form() {
    jQuery("#import_export_form").hide();
    jQuery("#idpdata").show();
    jQuery("#tabhead").show();
}
function showLink() {
    if( document.getElementById("login_link_check").checked)
        document.getElementById("dynamicText").style.display="block";
    else
        document.getElementById("dynamicText").style.display="none";
}

function add_css_tab(element) {
    jQuery(".mo_nav_tab_active ").removeClass("mo_nav_tab_active").removeClass("active");
    jQuery(element).addClass("mo_nav_tab_active");
}

function show_bundle()
{
    if(jQuery("#bundle_checked").is(":checked"))
    {
        jQuery("#bundle_content").css("display","block");
        jQuery("#license_content").css("display","none");
    }
    else
    {
        jQuery("#bundle_content").css("display","none");
        jQuery("#license_content").css("display","block");
    }
}

document.addEventListener("DOMContentLoaded", function () {
    var checkbox = document.getElementById("toggleCheckbox");
    var attributeTableSection = document.getElementById("attributeTableSection");
    var supportSection = document.getElementById("supportSection");
    
    if (localStorage.getItem("toggleCheckboxState") === "true") {
        checkbox.checked = true;
        attributeTableSection.style.display = "block";
        supportSection.style.display = "none";
    } else {
        checkbox.checked = false;
        attributeTableSection.style.display = "none";
        supportSection.style.display = "block";
    }
    checkbox.addEventListener("change", () => {
    localStorage.setItem("toggleCheckboxState", checkbox.checked);
    window.location.href = "index.php?option=com_miniorange_saml&tab=attribute_mapping";
    });

    if (urlParams.get("tab") === "attribute_mapping") {
        attributeTableSection.style.display = "block";
        supportSection.style.display = "none";
    }
});


document.addEventListener("DOMContentLoaded", function () {
    const checkbox = document.getElementById('toggleCheckbox');
    const form = document.getElementById('attribute_mapping_form');

    form.querySelectorAll('input, select, textarea, button').forEach(element => element.disabled = true);

    if (localStorage.getItem('toggleCheckboxState') === 'true') {
        checkbox.checked = true;
        form.querySelectorAll('input, select, textarea, button').forEach(element => element.disabled = false);
    }

    checkbox.addEventListener('change', () => {
        localStorage.setItem('toggleCheckboxState', checkbox.checked);
        if (checkbox.checked) {
        form.querySelectorAll('input, select, textarea, button').forEach(element => element.disabled = false);
        } else {
        form.querySelectorAll('input, select, textarea, button').forEach(element => element.disabled = true);
        }
    }); 
});

jQuery(document).ready(function () {
    jQuery('#save_attribute_mapping').click(function()
    {
        var usercontactattr = jQuery('input[name^=user_profile_attr_name]');
        var countUserContactAttributes = usercontactattr.length;
        let do_not_save_mapping=0;
        for(let i=0;i<countUserContactAttributes;i++)
        {
            for(let j=i+1;j<countUserContactAttributes;j++)
            {
                if(document.getElementsByName('user_profile_attr_name['+i+']')[0].value==document.getElementsByName('user_profile_attr_name['+j+']')[0].value )
                {
                        do_not_save_mapping=1; 
                        break;
                }
            } 
        }
        if(do_not_save_mapping)
        {
            alert('You cannot save same values in User Profile Attribute table');
        }else{
            jQuery('#attribute_mapping_form').submit();
        }
        
    });
    jQuery('#reset_attribute_mapping').click(function()
    {
        jQuery('#reset_mapp').submit();
    });

    
    jQuery('#attribute_information').click(function()
    {
            jQuery("#info1").slideToggle('fast');
    });
});

function remove_user_attibute(){
    if(countUserAttributes !== "0"){
        countUserAttributes -= 1;
        jQuery("#userProfileAttrDiv .userAttr:last").remove();
    }
}