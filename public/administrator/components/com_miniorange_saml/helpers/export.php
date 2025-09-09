<?php


include "\x42\x61\x73\x69\x63\105\156\165\x6d\x2e\x70\150\x70";
class mo_sp_description extends BasicEnum
{
    const sp_base_url = "\163\x70\137\142\x61\163\x65\x5f\x75\162\154";
    const sp_entity_id = "\x73\x70\x5f\145\x6e\164\x69\164\171\137\151\x64";
    const default_relay_state = "\x64\x65\x66\x61\165\x6c\x74\137\162\x65\154\141\171\x5f\163\x74\141\x74\145";
}
class mo_idp_info extends BasicEnum
{
    const idp_entity_id = "\x69\144\160\137\x65\x6e\x74\x69\x74\x79\137\151\144";
    const saml_request_sign = "\163\141\x6d\x6c\x5f\162\145\x71\x75\145\x73\x74\x5f\x73\151\147\x6e";
    const name_id_format = "\x6e\x61\155\145\x5f\x69\x64\x5f\146\157\x72\x6d\141\x74";
    const binding = "\142\151\x6e\144\x69\156\x67";
    const single_signon_service_url = "\x73\x69\x6e\147\154\x65\137\x73\x69\x67\x6e\157\156\x5f\x73\145\x72\x76\151\143\x65\137\x75\162\x6c";
    const single_logout_url = "\163\x69\x6e\x67\x6c\145\137\154\x6f\x67\157\165\x74\x5f\165\x72\154";
    const certificate = "\x63\x65\162\x74\x69\146\x69\x63\141\x74\145";
}
class mo_sso_login_settings extends BasicEnum
{
    const enable_redirect = "\x65\x6e\x61\x62\x6c\145\137\x72\145\x64\151\x72\x65\143\x74";
    const enable_admin_redirect = "\145\156\141\x62\x6c\x65\x5f\141\x64\x6d\151\x6e\137\x72\x65\144\x69\162\145\x63\x74";
    const email_error = "\145\x6d\141\151\154\x5f\x65\162\162\x6f\x72";
    const enable_manager_login = "\145\156\x61\x62\154\145\137\x6d\141\x6e\x61\x67\145\162\137\154\157\x67\x69\x6e";
    const enable_do_not_auto_create_users = "\x65\156\x61\x62\x6c\x65\x5f\x64\157\137\x6e\157\164\137\141\x75\x74\157\x5f\143\162\x65\x61\x74\x65\137\165\x73\145\x72\163";
}
class mo_attribute_mapping extends BasicEnum
{
    const enable_email = "\x65\x6e\141\x62\x6c\145\x5f\x65\x6d\141\x69\x6c";
    const disable_update_existing_users_attribute = "\144\x69\163\141\142\x6c\145\137\165\160\x64\x61\x74\x65\x5f\145\x78\151\x73\164\x69\x6e\x67\137\x75\x73\145\x72\x73\x5f\x61\164\x74\162\x69\142\165\164\x65";
    const username = "\x75\163\145\162\x6e\141\155\x65";
    const email = "\x65\155\141\151\x6c";
    const first_name = "\x66\x69\162\163\164\137\156\x61\x6d\145";
    const last_name = "\x6c\141\x73\164\x5f\x6e\x61\x6d\x65";
    const grp = "\x67\x72\x70";
    const user_profile_attributes = "\165\x73\145\x72\x5f\160\162\157\x66\x69\x6c\x65\x5f\141\164\x74\x72\x69\142\x75\x74\x65\163";
}
class mo_role_mapping extends BasicEnum
{
    const enable_saml_role_mapping = "\145\x6e\141\x62\154\x65\137\x73\141\155\154\x5f\162\157\154\x65\137\x6d\x61\x70\160\151\x6e\147";
    const mapping_value_default = "\x6d\141\x70\160\151\x6e\147\137\166\x61\154\165\x65\x5f\x64\x65\x66\x61\x75\x6c\164";
    const disable_existing_users_role_update = "\144\151\163\x61\142\154\145\x5f\x65\x78\x69\x73\x74\151\156\147\x5f\x75\x73\145\x72\x73\x5f\162\157\154\x65\137\165\x70\144\141\x74\x65";
    const disable_create_users = "\x64\151\x73\141\x62\154\x65\x5f\143\x72\x65\x61\164\145\x5f\165\x73\145\x72\x73";
    const role_mapping_key_value = "\x72\157\x6c\x65\x5f\x6d\x61\160\160\151\x6e\x67\x5f\x6b\145\171\x5f\166\x61\x6c\x75\145";
}
class mo_proxy extends BasicEnum
{
    const proxy_host_name = "\x70\162\x6f\x78\171\137\x68\x6f\x73\x74\x5f\156\141\x6d\145";
    const port_number = "\x70\x6f\162\x74\137\x6e\x75\155\142\x65\x72";
    const username = "\165\163\x65\x72\x6e\x61\155\145";
    const password = "\160\x61\x73\x73\167\x6f\x72\144";
}
