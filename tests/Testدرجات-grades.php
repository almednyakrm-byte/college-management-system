<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\GradesController;
use App\Repository\GradesRepository;
use App\Service\GradesService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestدرجاتGrades extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(GradesRepository::class);
        $this->service = $this->createMock(GradesService::class);
        $this->pdo = $this->createMock(\PDO::class);

        $this->repository->method('find')
            ->willReturn([
                ['id' => 1, 'name' => 'Grade 1'],
                ['id' => 2, 'name' => 'Grade 2'],
            ]);

        $this->repository->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Grade 1'],
                ['id' => 2, 'name' => 'Grade 2'],
            ]);

        $this->repository->method('create')
            ->willReturn(['id' => 3, 'name' => 'Grade 3']);

        $this->repository->method('update')
            ->willReturn(['id' => 1, 'name' => 'Updated Grade 1']);

        $this->repository->method('delete')
            ->willReturn(true);

        $this->service->method('getGrades')
            ->willReturn($this->repository);

        $this->service->method('createGrade')
            ->willReturn($this->repository->create());

        $this->service->method('updateGrade')
            ->willReturn($this->repository->update());

        $this->service->method('deleteGrade')
            ->willReturn($this->repository->delete());

        $this->controller = new GradesController($this->service);
    }

    public function testGetGrades()
    {
        $request = new Request();
        $response = $this->controller->getGrades($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Grade 1'], $response->getContent());
    }

    public function testGetGrade()
    {
        $request = new Request();
        $response = $this->controller->getGrade(1, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Grade 1'], $response->getContent());
    }

    public function testCreateGrade()
    {
        $request = new Request([], [], ['name' => 'Grade 3']);
        $response = $this->controller->createGrade($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(['id' => 3, 'name' => 'Grade 3'], $response->getContent());
    }

    public function testUpdateGrade()
    {
        $request = new Request([], [], ['name' => 'Updated Grade 1']);
        $response = $this->controller->updateGrade(1, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Updated Grade 1'], $response->getContent());
    }

    public function testDeleteGrade()
    {
        $request = new Request();
        $response = $this->controller->deleteGrade(1, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertTrue($response->getContent());
    }
}


Note: This code assumes that the `GradesController` class has methods for each of the CRUD operations, and that the `GradesService` class provides the necessary logic for interacting with the `GradesRepository` class. The `GradesRepository` class is mocked to return the expected data for each test.