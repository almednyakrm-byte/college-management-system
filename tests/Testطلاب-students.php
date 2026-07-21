<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\StudentsController;
use App\Repository\StudentsRepository;
use App\Service\StudentsService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestطلابStudents extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(StudentsRepository::class);
        $this->service = $this->createMock(StudentsService::class);
        $this->controller = new StudentsController($this->repository, $this->service);
    }

    public function testGetStudents()
    {
        $expectedResponse = ['students' => []];
        $this->repository->expects($this->once())
            ->method('getAll')
            ->willReturn($expectedResponse);
        $response = $this->controller->getStudents();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateStudent()
    {
        $studentData = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $expectedResponse = ['message' => 'Student created successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('exec')
            ->willReturn(1);
        $this->repository->expects($this->once())
            ->method('create')
            ->with($studentData)
            ->willReturn($expectedResponse);
        $response = $this->controller->createStudent($studentData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateStudent()
    {
        $studentId = 1;
        $studentData = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $expectedResponse = ['message' => 'Student updated successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('exec')
            ->willReturn(1);
        $this->repository->expects($this->once())
            ->method('update')
            ->with($studentId, $studentData)
            ->willReturn($expectedResponse);
        $response = $this->controller->updateStudent($studentId, $studentData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteStudent()
    {
        $studentId = 1;
        $expectedResponse = ['message' => 'Student deleted successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('exec')
            ->willReturn(1);
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($studentId)
            ->willReturn($expectedResponse);
        $response = $this->controller->deleteStudent($studentId);
        $this->assertEquals($expectedResponse, $response);
    }
}



// App\Controller\StudentsController.php
namespace App\Controller;

use App\Repository\StudentsRepository;
use App\Service\StudentsService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class StudentsController
{
    private $repository;
    private $service;

    public function __construct(StudentsRepository $repository, StudentsService $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function getStudents()
    {
        return $this->repository->getAll();
    }

    public function createStudent(Request $request)
    {
        $studentData = $request->request->all();
        return $this->repository->create($studentData);
    }

    public function updateStudent(Request $request, int $studentId)
    {
        $studentData = $request->request->all();
        return $this->repository->update($studentId, $studentData);
    }

    public function deleteStudent(int $studentId)
    {
        return $this->repository->delete($studentId);
    }
}



// App\Repository\StudentsRepository.php
namespace App\Repository;

use PDO;

class StudentsRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        // Implement logic to retrieve all students
    }

    public function create(array $studentData)
    {
        // Implement logic to create a new student
    }

    public function update(int $studentId, array $studentData)
    {
        // Implement logic to update an existing student
    }

    public function delete(int $studentId)
    {
        // Implement logic to delete a student
    }
}



// App\Service\StudentsService.php
namespace App\Service;

class StudentsService
{
    // Implement logic for students service
}