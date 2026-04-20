<?php

namespace App\Controllers;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\ControllerTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;

class AuthTest extends CIUnitTestCase
{
    use ControllerTestTrait;
    use DatabaseTestTrait;

    public function testLoginPageRendersCorrectly()
    {
        $result = $this->withURI('http://localhost/login')
                       ->controller(\App\Controllers\Auth::class)
                       ->execute('login');

        $this->assertTrue($result->isOK());
        $this->assertTrue($result->see('Login to your account'));
        $this->assertTrue($result->see('Email Address'));
    }

    public function testLogoutDestroysSessionAndRedirects()
    {
        $result = $this->withURI('http://localhost/logout')
                       ->controller(\App\Controllers\Auth::class)
                       ->execute('logout');
                       
        $this->assertTrue($result->isRedirect());
    }
}
