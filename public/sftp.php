<?php 

try {
	$host = 'sftp.biobridgeglobal.org';
	$port = 22;
	$passphrase = 'Superhero999';
	$username = 'tsluser';
	$publicKey = 'public.pub'; // Path to your public key
	$privateKey = 'private.pem'; // Path to your private key


	// Establish a connection
	$connection = ssh2_connect($host, $port);
	if (!$connection) {
		die('Connection failed');
	}

	// Authenticate using public key
	if (!ssh2_auth_pubkey_file($connection, $username, $publicKey, $privateKey, $passphrase)) {
		die('Authentication failed');
	}

	// Initialize SFTP
	$sftp = ssh2_sftp($connection);
	if (!$sftp) {
		die('SFTP session failed');
	}


	var_dump($connection);
	// Perform file operations
	// Example: Reading a file
	/*$remoteFile = 'remote_path/file.txt';
	$localFile = 'local_path/file.txt';

	$stream = fopen("ssh2.sftp://$sftp/$remoteFile", 'r');
	if (!$stream) {
		die('Could not open file');
	}

	$contents = stream_get_contents($stream);
	file_put_contents($localFile, $contents);

	fclose($stream);*/

	// Close the connection
	unset($connection);
		
	
	
}
catch (\Exception $e) {
	return print $e->getMessage();
}
