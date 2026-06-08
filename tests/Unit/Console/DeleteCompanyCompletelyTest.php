<?php

namespace Tests\Unit\Console;

use App\Console\Commands\DeleteCompanyCompletely;
use PHPUnit\Framework\TestCase;
use Mockery;

class DeleteCompanyCompletelyTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testDeletionOrderIsCorrect()
    {
        $command = new DeleteCompanyCompletely();
        $reflection = new \ReflectionClass($command);
        $property = $reflection->getProperty('deletionOrder');
        $property->setAccessible(true);
        $deletionOrder = $property->getValue($command);

        $this->assertIsArray($deletionOrder);
        $this->assertContains('data_relay_notes', $deletionOrder);
        $this->assertContains('tasks', $deletionOrder);
        $this->assertContains('workflows', $deletionOrder);
        $this->assertContains('balances', $deletionOrder);
        $this->assertContains('residents', $deletionOrder);
        $this->assertEquals('data_relay_notes', $deletionOrder[0]);
        $this->assertEquals('user_user', end($deletionOrder));
    }

    public function testDeletionOrderContainsExpectedTables()
    {
        $command = new DeleteCompanyCompletely();
        $reflection = new \ReflectionClass($command);
        $property = $reflection->getProperty('deletionOrder');
        $property->setAccessible(true);
        $deletionOrder = $property->getValue($command);

        $expectedTables = [
            'data_relay_notes',
            'tasks',
            'workflows',
            'workflows_archived',
            'balances',
            'residents',
            'payers',
            'payer_types',
            'insurance_companies',
            'facilities',
            'imports',
            'external_reports',
            'test_workflow_files',
            'filters',
            'color_labels',
            'color_label_change_logs',
            'color_label_orders',
            'staff',
            'change_logs',
            'notes',
            'support',
            'settings',
            'company_task_statuses',
            'workflow_development_rules',
            'workflow_templates',
            'task_owner_rules',
            'company_report',
            'company_role_position',
            'company_position',
            'user_user'
        ];
        foreach ($expectedTables as $table) {
            $this->assertContains($table, $deletionOrder, "Table '$table' should be in deletion order");
        }
    }

    public function testHandleRelationsMethodExists()
    {
        $command = new DeleteCompanyCompletely();
        $reflection = new \ReflectionClass($command);

        $this->assertTrue($reflection->hasMethod('handleRelations'));

        $method = $reflection->getMethod('handleRelations');
        $this->assertTrue($method->isPrivate());

        $parameters = $method->getParameters();
        $this->assertCount(2, $parameters);
        $this->assertEquals('companyId', $parameters[0]->getName());
        $this->assertEquals('progress', $parameters[1]->getName());
    }

    public function testDeleteFromTableMethodExists()
    {
        $command = new DeleteCompanyCompletely();
        $reflection = new \ReflectionClass($command);

        $this->assertTrue($reflection->hasMethod('deleteFromTable'));

        $method = $reflection->getMethod('deleteFromTable');
        $this->assertTrue($method->isPrivate());

        $parameters = $method->getParameters();
        $this->assertCount(2, $parameters);
        $this->assertEquals('tableName', $parameters[0]->getName());
        $this->assertEquals('companyId', $parameters[1]->getName());
    }
}
