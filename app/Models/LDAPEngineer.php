<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class LDAPEngineer extends Model
{

    public $fullName;
    public $email;
    public $samAccountName;

    /**
     * LDAPUser constructor.
     *
     * @param string $fullName
     * @param string $email
     * @param string $samAccountName
     */
    public function __construct($fullName, $email, $samAccountName)
    {
        $this->fullName = $fullName;
        $this->email = $email;
        $this->samAccountName = $samAccountName;
    }

    /**
     * Fetch LDAP data and create LDAPUser instances.
     *
     * @return array An array of LDAPUser instances.
     */
    public static function fetchFromLDAP()
    {
        $ldapServer = '10.105.33.31';
        $ldapPort = 389;
        $ldapUsername = 'MSI\Administrator';
        $ldapPassword = 'msidcm@DMIN2019';
        $ldapBaseDn = 'dc=msi,dc=com';

        $ldapConn = ldap_connect($ldapServer, $ldapPort);
        ldap_set_option($ldapConn, LDAP_OPT_PROTOCOL_VERSION, 3);
        ldap_set_option($ldapConn, LDAP_OPT_REFERRALS, 0);

        ldap_bind($ldapConn, $ldapUsername, $ldapPassword);

        $searchFilter = '(&(objectClass=person)(objectCategory=Person)(sAMAccountName=*)(memberOf=CN=ASA System Engineers,CN=Users,DC=msi,DC=com))';

        $searchResults = ldap_search($ldapConn, $ldapBaseDn, $searchFilter);
        $entries = ldap_get_entries($ldapConn, $searchResults);

        ldap_close($ldapConn);

        $ldapUsers = [];
        foreach ($entries as $entry) {
            if (!empty($entry['samaccountname'][0])) {
                $email = !empty($entry['mail'][0]) ? strtolower(trim($entry['mail'][0])) : '';
                $sn = !empty($entry['sn'][0]) ? trim($entry['sn'][0]) : '';
                $givenName = !empty($entry['givenname'][0]) ? trim($entry['givenname'][0]) : '';

                $fullName = $givenName . ' ' . $sn;
                $samAccountName = $entry['samaccountname'][0];

                $ldapUsers[] = new self($fullName, $email, $samAccountName);
            }
        }

        return $ldapUsers;
    }

    public static function SupervisorLDAP()
    {
        $ldapServer = '10.105.33.31';
        $ldapPort = 389;
        $ldapUsername = 'MSI\Administrator';
        $ldapPassword = 'msidcm@DMIN2019';
        $ldapBaseDn = 'dc=msi,dc=com';

        $ldapConn = ldap_connect($ldapServer, $ldapPort);
        ldap_set_option($ldapConn, LDAP_OPT_PROTOCOL_VERSION, 3);
        ldap_set_option($ldapConn, LDAP_OPT_REFERRALS, 0);

        ldap_bind($ldapConn, $ldapUsername, $ldapPassword);

        // $searchFilter = '(&(objectClass=person)(objectCategory=Person)(sAMAccountName=*)(memberOf=CN=ASA System Engineers,CN=Users,DC=msi,DC=com))';
        $searchFilter = '(&(objectCategory=Person)(sAMAccountName=*)(memberOf=CN=ASA System Leaders,CN=Users,DC=msi,DC=com))';

        $searchResults = ldap_search($ldapConn, $ldapBaseDn, $searchFilter);
        $entries = ldap_get_entries($ldapConn, $searchResults);

        ldap_close($ldapConn);

        $ldapUsers = [];
        foreach ($entries as $entry) {
            if (!empty($entry['samaccountname'][0])) {
                $email = !empty($entry['mail'][0]) ? strtolower(trim($entry['mail'][0])) : '';
                $sn = !empty($entry['sn'][0]) ? trim($entry['sn'][0]) : '';
                $givenName = !empty($entry['givenname'][0]) ? trim($entry['givenname'][0]) : '';

                $fullName = $givenName . ' ' . $sn;
                $samAccountName = $entry['samaccountname'][0];

                $ldapUsers[] = new self($fullName, $email, $samAccountName);
            }
        }

        return $ldapUsers;
    }
}


