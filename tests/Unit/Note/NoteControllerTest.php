<?php

namespace Tests\Unit\Note;

use App\Http\Controllers\API\NoteController;
use App\ARP\Note\Services\NoteService;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;
use Mockery;

class NoteControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Test that the controller constructor properly injects NoteService
     */
    public function testControllerConstructorInjectsNoteService()
    {
        // Mock NoteService
        $noteService = Mockery::mock(NoteService::class);

        // Create the controller
        $controller = new NoteController($noteService);

        // Use reflection to check if the service was properly injected
        $reflection = new \ReflectionClass($controller);
        $property = $reflection->getProperty('noteService');
        $property->setAccessible(true);

        $this->assertSame($noteService, $property->getValue($controller));
    }

    /**
     * Test that the controller has the expected method
     */
    public function testControllerHasUpdateNotesStatusMethod()
    {
        // Mock NoteService
        $noteService = Mockery::mock(NoteService::class);

        // Create the controller
        $controller = new NoteController($noteService);

        // Check if the method exists
        $this->assertTrue(method_exists($controller, 'updateNotesStatus'));
    }
}
