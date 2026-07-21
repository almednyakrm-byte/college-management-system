<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ExamsController;
use App\Repository\ExamsRepository;
use App\Service\ExamsService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testامتحانات_exams extends TestCase
{
    private $examsController;
    private $examsRepository;
    private $examsService;
    private $router;

    protected function setUp(): void
    {
        $this->examsRepository = $this->createMock(ExamsRepository::class);
        $this->examsService = $this->createMock(ExamsService::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->examsController = new ExamsController($this->examsRepository, $this->examsService, $this->router);
    }

    public function testGetAllExams()
    {
        $this->examsRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Exam 1'],
                ['id' => 2, 'name' => 'Exam 2'],
            ]);

        $response = $this->examsController->getAllExams();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateExam()
    {
        $request = new Request([], [], ['name' => 'Exam 3']);
        $this->examsService->expects($this->once())
            ->method('createExam')
            ->with(['name' => 'Exam 3'])
            ->willReturn(['id' => 3, 'name' => 'Exam 3']);

        $response = $this->examsController->createExam($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateExam()
    {
        $request = new Request([], [], ['id' => 1, 'name' => 'Exam 1 Updated']);
        $this->examsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Exam 1']);
        $this->examsService->expects($this->once())
            ->method('updateExam')
            ->with(['id' => 1, 'name' => 'Exam 1 Updated'])
            ->willReturn(['id' => 1, 'name' => 'Exam 1 Updated']);

        $response = $this->examsController->updateExam($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteExam()
    {
        $this->examsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Exam 1']);
        $this->examsService->expects($this->once())
            ->method('deleteExam')
            ->with(1);

        $response = $this->examsController->deleteExam(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


Note: This test file assumes that the `ExamsController` class has methods for CRUD operations and uses the `ExamsRepository` and `ExamsService` classes for database operations. The `RouterInterface` is used for routing. The test file uses the `createMock` method to create mock objects for the repository, service, and router. The test methods verify the behavior of the controller methods by checking the HTTP status code and content type of the response.