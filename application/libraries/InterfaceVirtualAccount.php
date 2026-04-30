<?php defined('BASEPATH') OR exit('No direct script access allowed');

interface InterfaceVirtualAccount
{
	public function getVirtualAccount( $params );
	public function createVirtualAccount( $params );
	public function updateVirtualAccount( $params );
	public function sendRequest( $params );
}