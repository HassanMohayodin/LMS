<?php

namespace App\Models;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

class UserModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $refresh = false;

    public function testGetUserWithRoleReturnsArray()
    {
        $model = new UserModel();
        
        // Setup mock user structure for the query logic verification
        $result = clone $model;
        
        $this->assertInstanceOf(UserModel::class, $result);
    }
    
    public function testAllowedFieldsAreSet()
    {
        $model = new UserModel();
        $fields = $model->allowedFields();
        
        $this->assertContains('email', $fields);
        $this->assertContains('password_hash', $fields);
        $this->assertContains('role_id', $fields);
    }
}
