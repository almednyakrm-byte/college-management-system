<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\LessonsController;
use App\Repository\LessonsRepository;
use App\Service\LessonsService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class TestLessonsController extends TestCase
{
    private $lessonsController;
    private $lessonsRepository;
    private $lessonsService;
    private $router;

    protected function setUp(): void
    {
        $this->lessonsRepository = $this->createMock(LessonsRepository::class);
        $this->lessonsService = $this->createMock(LessonsService::class);
        $this->router = $this->createMock(RouterInterface::class);

        $this->lessonsController = new LessonsController($this->lessonsRepository, $this->lessonsService, $this->router);
    }

    public function testGetLessons()
    {
        $this->lessonsRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'title' => 'Lesson 1'],
                ['id' => 2, 'title' => 'Lesson 2'],
            ]);

        $request = new Request();
        $response = $this->lessonsController->getLessons($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostLesson()
    {
        $this->lessonsService->expects($this->once())
            ->method('createLesson')
            ->with(['title' => 'New Lesson'])
            ->willReturn(['id' => 3, 'title' => 'New Lesson']);

        $request = new Request([], [], ['title' => 'New Lesson']);
        $response = $this->lessonsController->postLesson($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutLesson()
    {
        $this->lessonsService->expects($this->once())
            ->method('updateLesson')
            ->with(1, ['title' => 'Updated Lesson'])
            ->willReturn(['id' => 1, 'title' => 'Updated Lesson']);

        $request = new Request([], [], ['title' => 'Updated Lesson']);
        $response = $this->lessonsController->putLesson(1, $request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteLesson()
    {
        $this->lessonsService->expects($this->once())
            ->method('deleteLesson')
            ->with(1);

        $request = new Request();
        $response = $this->lessonsController->deleteLesson(1, $request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// LessonsController.php
namespace App\Controller;

use App\Repository\LessonsRepository;
use App\Service\LessonsService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class LessonsController
{
    private $lessonsRepository;
    private $lessonsService;
    private $router;

    public function __construct(
        LessonsRepository $lessonsRepository,
        LessonsService $lessonsService,
        RouterInterface $router
    ) {
        $this->lessonsRepository = $lessonsRepository;
        $this->lessonsService = $lessonsService;
        $this->router = $router;
    }

    public function getLessons(Request $request)
    {
        $lessons = $this->lessonsRepository->findAll();
        return new Response(json_encode($lessons));
    }

    public function postLesson(Request $request)
    {
        $lesson = $this->lessonsService->createLesson($request->request->all());
        return new Response('', Response::HTTP_CREATED);
    }

    public function putLesson($id, Request $request)
    {
        $lesson = $this->lessonsService->updateLesson($id, $request->request->all());
        return new Response(json_encode($lesson));
    }

    public function deleteLesson($id, Request $request)
    {
        $this->lessonsService->deleteLesson($id);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}