<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

final class TaskApiControllerTest extends WebTestCase
{
    public function testListTasksReturnsEmptyArray(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/tasks');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/json');

        $content = json_decode($client->getResponse()->getContent(), true);
        $this->assertIsArray($content);
        $this->assertArrayHasKey('data', $content);
        $this->assertIsArray($content['data']);
    }

    public function testCreateTaskWithValidData(): void
    {
        $client = static::createClient();
        
        $client->request(
            'POST',
            '/api/tasks',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'title' => 'Test Task',
                'status' => 'pending'
            ])
        );

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);
        $this->assertResponseHeaderSame('content-type', 'application/json');

        $content = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('data', $content);
        $this->assertArrayHasKey('id', $content['data']);
        $this->assertArrayHasKey('title', $content['data']);
        $this->assertSame('Test Task', $content['data']['title']);
        $this->assertSame('pending', $content['data']['status']);
    }

    public function testCreateTaskWithInvalidDataReturnsValidationError(): void
    {
        $client = static::createClient();
        
        $client->request(
            'POST',
            '/api/tasks',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'title' => 'AB'
            ])
        );

        $this->assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
        $content = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('errors', $content);
    }

    public function testUpdateTask(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/tasks',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['title' => 'Original Task'])
        );

        $createContent = json_decode($client->getResponse()->getContent(), true);
        $taskId = $createContent['data']['id'];

        $client->request(
            'PUT',
            '/api/tasks/' . $taskId,
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'title' => 'Updated Task',
                'status' => 'done'
            ])
        );

        $this->assertResponseIsSuccessful();
        $updateContent = json_decode($client->getResponse()->getContent(), true);
        $this->assertSame('Updated Task', $updateContent['data']['title']);
        $this->assertSame('done', $updateContent['data']['status']);
    }

    public function testUpdateNonExistentTaskReturnsNotFound(): void
    {
        $client = static::createClient();

        $client->request(
            'PUT',
            '/api/tasks/01935df2-8c84-7c24-8fdc-8765c5c89012',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['title' => 'Updated'])
        );

        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
        
        $content = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('error', $content);
        $this->assertIsArray($content['error']);
        $this->assertArrayHasKey('status_code', $content['error']);
        $this->assertArrayHasKey('message', $content['error']);
        $this->assertSame(404, $content['error']['status_code']);
    }

    public function testDeleteTask(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/tasks',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['title' => 'Task to Delete'])
        );

        $createContent = json_decode($client->getResponse()->getContent(), true);
        $taskId = $createContent['data']['id'];

        $client->request('DELETE', '/api/tasks/' . $taskId);

        $this->assertResponseIsSuccessful();
        $content = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('message', $content);
    }

    public function testDeleteNonExistentTaskReturnsNotFound(): void
    {
        $client = static::createClient();

        $client->request('DELETE', '/api/tasks/01935df2-8c84-7c24-8fdc-8765c5c89012');

        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
        
        $content = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('error', $content);
        $this->assertIsArray($content['error']);
        $this->assertArrayHasKey('status_code', $content['error']);
        $this->assertArrayHasKey('message', $content['error']);
        $this->assertSame(404, $content['error']['status_code']);
    }
}
