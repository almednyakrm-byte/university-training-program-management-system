<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Panther\PantherTestCase;
use Symfony\Component\Panther\DomCrawler\Crawler;
use Symfony\Component\Panther\DomCrawler\Form;
use App\Repository\ProgrammeFormationRepository;
use App\Entity\ProgrammeFormation;
use PHPUnit\Framework\MockObject\MockObject;

class TestProgrammeFormationController extends PantherTestCase
{
    private $programmeFormationRepository;

    protected function setUp(): void
    {
        $this->programmeFormationRepository = $this->createMock(ProgrammeFormationRepository::class);
    }

    public function testGetProgrammeFormations(): void
    {
        $this->programmeFormationRepository
            ->expects($this->once())
            ->method('findAll')
            ->willReturn([
                new ProgrammeFormation('Programme 1', 'Description 1'),
                new ProgrammeFormation('Programme 2', 'Description 2'),
            ]);

        $client = static::createClient();
        $crawler = $client->request('GET', '/programme-formations');

        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertSelectorTextContains('h1', 'Liste des programmes de formation');
    }

    public function testGetProgrammeFormation(): void
    {
        $programmeFormation = new ProgrammeFormation('Programme 1', 'Description 1');
        $this->programmeFormationRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($programmeFormation);

        $client = static::createClient();
        $crawler = $client->request('GET', '/programme-formations/1');

        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertSelectorTextContains('h1', 'Programme de formation');
    }

    public function testCreateProgrammeFormation(): void
    {
        $programmeFormation = new ProgrammeFormation('Programme 1', 'Description 1');
        $this->programmeFormationRepository
            ->expects($this->once())
            ->method('save')
            ->with($programmeFormation);

        $client = static::createClient();
        $crawler = $client->request('POST', '/programme-formations', [
            'nom' => 'Programme 1',
            'description' => 'Description 1',
        ]);

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
        $this->assertSelectorTextContains('h1', 'Programme de formation créé');
    }

    public function testUpdateProgrammeFormation(): void
    {
        $programmeFormation = new ProgrammeFormation('Programme 1', 'Description 1');
        $this->programmeFormationRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($programmeFormation);
        $this->programmeFormationRepository
            ->expects($this->once())
            ->method('save')
            ->with($programmeFormation);

        $client = static::createClient();
        $crawler = $client->request('PUT', '/programme-formations/1', [
            'nom' => 'Programme 2',
            'description' => 'Description 2',
        ]);

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
        $this->assertSelectorTextContains('h1', 'Programme de formation mis à jour');
    }

    public function testDeleteProgrammeFormation(): void
    {
        $programmeFormation = new ProgrammeFormation('Programme 1', 'Description 1');
        $this->programmeFormationRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($programmeFormation);
        $this->programmeFormationRepository
            ->expects($this->once())
            ->method('remove')
            ->with($programmeFormation);

        $client = static::createClient();
        $crawler = $client->request('DELETE', '/programme-formations/1');

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
        $this->assertSelectorTextContains('h1', 'Programme de formation supprimé');
    }

    public function testDeleteProgrammeFormationNotFound(): void
    {
        $this->programmeFormationRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $client = static::createClient();
        $crawler = $client->request('DELETE', '/programme-formations/1');

        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }
}


Note: This test file assumes that you have a `ProgrammeFormation` entity and a `ProgrammeFormationRepository` class that provides methods for CRUD operations. The `createMock` method is used to create a mock object for the repository, which allows you to define the expected behavior of the repository methods.