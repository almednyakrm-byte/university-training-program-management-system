<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\طلابController;
use App\Repository\طلابRepository;
use App\Entity\طلاب;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Paginator\PaginatorInterface;

class Testطلاب extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(طلابRepository::class);
        $this->controller = new طلابController($this->repository);
    }

    public function testGetAll()
    {
        $expectedData = [
            new طلاب(),
            new طلاب(),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedData);

        $response = $this->controller->getAll();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedData), $response->getContent());
    }

    public function testGetById()
    {
        $expectedData = new طلاب();

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedData);

        $response = $this->controller->getById(1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedData), $response->getContent());
    }

    public function testGetByIdNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getById(1);
    }

    public function testCreate()
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ];

        $expectedData = new طلاب();

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO students (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock('PDOStatement'));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $data['name'], 'email' => $data['email']]);

        $response = $this->controller->create($data);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdate()
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ];

        $expectedData = new طلاب();

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE students SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock('PDOStatement'));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $data['name'], 'email' => $data['email'], 'id' => 1]);

        $response = $this->controller->update(1, $data);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDelete()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM students WHERE id = :id')
            ->willReturn($this->createMock('PDOStatement'));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);

        $response = $this->controller->delete(1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

1.  `testGetAll`: Tests the `getAll` method to ensure it returns a list of students.
2.  `testGetById`: Tests the `getById` method to ensure it returns a student by ID.
3.  `testGetByIdNotFound`: Tests the `getById` method to ensure it throws a `NotFoundHttpException` when the student is not found.
4.  `testCreate`: Tests the `create` method to ensure it creates a new student.
5.  `testUpdate`: Tests the `update` method to ensure it updates an existing student.
6.  `testDelete`: Tests the `delete` method to ensure it deletes a student.

Note that this test file uses a mocked PDO object to simulate database interactions. The `createMock` method is used to create mock objects for the `PDO` and `طلابRepository` classes. The `expects` method is used to specify the expected behavior of the mock objects.