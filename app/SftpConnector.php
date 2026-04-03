<?php

namespace App;

class SftpConnector
{
    public static function connect($host, $port, $username, $privateKey, $passphrase = '')
    {
        $connection = \ssh2_connect($host, $port);
        if (!$connection) {
            throw new \Exception('Connection failed');
        }

        if (!ssh2_auth_pubkey_file($connection, $username, $privateKey, null, $passphrase)) {
            throw new \Exception('Authentication failed');
        }

        $sftp = ssh2_sftp($connection);
        if (!$sftp) {
            throw new \Exception('SFTP session failed');
        }

        // Return the SFTP resource
        return $sftp;
    }

    public static function listFiles($sftp, $remotePath)
    {
        $dirHandle = opendir("ssh2.sftp://$sftp$remotePath");
        if (!$dirHandle) {
            throw new \Exception("Failed to open directory: $remotePath");
        }

        $files = [];
        while (($file = readdir($dirHandle)) !== false) {
            if ($file !== '.' && $file !== '..') {
                $files[] = $file;
            }
        }

        closedir($dirHandle);

        return $files;
    }
}
