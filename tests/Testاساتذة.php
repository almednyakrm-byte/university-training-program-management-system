<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\ProfessorController;
use App\Repository\ProfessorRepository;
use App\Entity\Professor;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class TestProfessor extends TestCase
{
    private $controller;
    private $repository;
    private $tokenStorage;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(ProfessorRepository::class);
        $this->tokenStorage = $this->createMock(TokenStorageInterface::class);
        $this->controller = new ProfessorController($this->repository, $this->tokenStorage);
    }

    public function testGetProfessors()
    {
        $professors = [
            new Professor('John Doe', 'john@example.com'),
            new Professor('Jane Doe', 'jane@example.com'),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($professors);

        $response = $this->controller->getProfessors();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($professors), $response->getContent());
    }

    public function testGetProfessor()
    {
        $professor = new Professor('John Doe', 'john@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($professor);

        $response = $this->controller->getProfessor(1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($professor), $response->getContent());
    }

    public function testGetProfessorNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getProfessor(1);
    }

    public function testCreateProfessor()
    {
        $professor = new Professor('John Doe', 'john@example.com');

        $this->repository->expects($this->once())
            ->method('save')
            ->with($professor);

        $request = new Request([], [], [], [], [], ['json' => ['name' => 'John Doe', 'email' => 'john@example.com']]);

        $response = $this->controller->createProfessor($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($professor), $response->getContent());
    }

    public function testUpdateProfessor()
    {
        $professor = new Professor('John Doe', 'john@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($professor);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($professor);

        $request = new Request([], [], [], [], [], ['json' => ['name' => 'John Doe', 'email' => 'john@example.com']]);

        $response = $this->controller->updateProfessor(1, $request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($professor), $response->getContent());
    }

    public function testUpdateProfessorNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request([], [], [], [], [], ['json' => ['name' => 'John Doe', 'email' => 'john@example.com']]);

        $this->controller->updateProfessor(1, $request);
    }

    public function testDeleteProfessor()
    {
        $professor = new Professor('John Doe', 'john@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($professor);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with($professor);

        $response = $this->controller->deleteProfessor(1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteProfessorNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->deleteProfessor(1);
    }
}