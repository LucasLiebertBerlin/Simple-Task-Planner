<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class TaskControllerTest extends WebTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testGetTasks(): void
    {
        $this->client->request('GET', '/tasks');
        
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/json');
    }

    public function testCreateTask(): void
    {
        $this->client->request(
            'POST',
            '/tasks',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'title' => 'Test Task',
                'description' => 'Test Description',
                'isDone' => false
            ])
        );

        $this->assertResponseStatusCodeSame(201);
        
        $data = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('id', $data);
        $this->assertEquals('Test Task', $data['title']);
    }

    public function testCreateTaskWithoutTitle(): void
    {
        $this->client->request(
            'POST',
            '/tasks',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'description' => 'Test Description'
            ])
        );

        $this->assertResponseStatusCodeSame(400);
    }

    public function testUpdateTask(): void
    {
        // First create a task
        $this->client->request(
            'POST',
            '/tasks',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['title' => 'Original Title'])
        );

        $data = json_decode($this->client->getResponse()->getContent(), true);
        $taskId = $data['id'];

        // Then update it
        $this->client->request(
            'PUT',
            "/tasks/{$taskId}",
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['title' => 'Updated Title', 'isDone' => true])
        );

        $this->assertResponseIsSuccessful();
        
        $updatedData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertEquals('Updated Title', $updatedData['title']);
        $this->assertTrue($updatedData['isDone']);
    }

    public function testDeleteTask(): void
    {
        // First create a task
        $this->client->request(
            'POST',
            '/tasks',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['title' => 'Task to Delete'])
        );

        $data = json_decode($this->client->getResponse()->getContent(), true);
        $taskId = $data['id'];

        // Then delete it
        $this->client->request('DELETE', "/tasks/{$taskId}");

        $this->assertResponseStatusCodeSame(204);
    }

    public function testDeleteNonExistentTask(): void
    {
        $this->client->request('DELETE', '/tasks/99999');

        $this->assertResponseStatusCodeSame(404);
    }
}
