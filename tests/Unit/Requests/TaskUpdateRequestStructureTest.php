<?php

namespace Tests\Unit\Requests;

use PHPUnit\Framework\TestCase;
use ReflectionClass;

class TaskUpdateRequestStructureTest extends TestCase
{
    public function testWithValidatorMethodSourceStructure()
    {
        $reflection = new ReflectionClass(\App\Http\Requests\Task\TaskUpdateRequest::class);
        $filename = $reflection->getFileName();
        $method = $reflection->getMethod('withValidator');
        $start_line = $method->getStartLine() - 1;
        $end_line = $method->getEndLine();
        $length = $end_line - $start_line;

        $source = file($filename);
        $methodSource = implode("", array_slice($source, $start_line, $length));

        // Verify removed validation logic is not present
        $this->assertStringNotContainsString('isUserCanUpdateFields', $methodSource);
        $this->assertStringNotContainsString('isUserCanUpdateDate', $methodSource);

        // Verify essential logic is still present
        $this->assertStringContainsString('userCanEditTask', $methodSource);
        $this->assertStringContainsString('isUserAndResidentBelongToOneFacility', $methodSource);
        $this->assertStringContainsString('isUserAndOwnerBelongToOneFacility', $methodSource);
        $this->assertStringContainsString('isTaskAndOwnerBelongToOneFacility', $methodSource);
    }

    public function testMessagesMethodStructure()
    {
        $reflection = new ReflectionClass(\App\Http\Requests\Task\TaskUpdateRequest::class);
        $filename = $reflection->getFileName();
        $method = $reflection->getMethod('messages');
        $start_line = $method->getStartLine() - 1;
        $end_line = $method->getEndLine();
        $length = $end_line - $start_line;

        $source = file($filename);
        $methodSource = implode("", array_slice($source, $start_line, $length));

        // Verify messages method structure is correct
        $this->assertStringContainsString('return [', $methodSource);
        $this->assertStringContainsString('status.in', $methodSource);
        $this->assertStringContainsString('validation.status_not_exist_enabled', $methodSource);
    }

    /**
     * Test that verifies all the changes implemented in the TaskUpdateRequest
     * This serves as a comprehensive verification of the refactoring
     */
    public function testAllChangesImplementedCorrectly()
    {
        $reflection = new ReflectionClass(\App\Http\Requests\Task\TaskUpdateRequest::class);

        // 1. Verify removed methods
        $this->assertFalse($reflection->hasMethod('isUserCanUpdateFields'));
        $this->assertFalse($reflection->hasMethod('isUserCanUpdateDate'));

        // 2. Verify essential methods remain
        $this->assertTrue($reflection->hasMethod('authorize'));
        $this->assertTrue($reflection->hasMethod('rules'));
        $this->assertTrue($reflection->hasMethod('withValidator'));
        $this->assertTrue($reflection->hasMethod('messages'));

        // 3. Verify source code changes
        $filename = $reflection->getFileName();
        $source = file_get_contents($filename);

        // Removed imports
        $this->assertStringNotContainsString('use Illuminate\Http\Request;', $source);
        $this->assertStringNotContainsString('use Carbon\Carbon;', $source);

        // Removed validation call
        $this->assertStringNotContainsString('($this->owner_id) && !$this->status ? $this->isUserCanUpdateFields($validator) : null;', $source);

        // Essential functionality preserved
        $this->assertStringContainsString('userCanEditTask', $source);
        $this->assertStringContainsString('isUserAndResidentBelongToOneFacility', $source);

        // Test passes if all structural changes are verified
        $this->assertTrue(true);
    }
}
