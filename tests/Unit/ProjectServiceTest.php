<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Application\Projects\Services\ProjectService;
use App\Application\Projects\Repositories\ProjectRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Models\Project;
use App\Domain\Projects\Exceptions\InvalidProjectStatusTransitionException;
use Mockery;
use Mockery\MockInterface;

class ProjectServiceTest extends TestCase
{
    /**
     * @var ProjectRepositoryInterface|MockInterface
     */
    private $projectRepository;

    private ProjectService $projectService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->projectRepository = Mockery::mock(ProjectRepositoryInterface::class);
        $this->projectService = new ProjectService($this->projectRepository);
    }

    public function test_change_status_allowed_transition()
    {
        // Arrange
        $project = new Project();
        $project->status = 'planned';
        
        $this->projectRepository
            ->shouldReceive('update')
            ->once()
            ->with($project, ['status' => 'active'])
            ->andReturn(true);

        // Act
        $result = $this->projectService->changeStatus($project, ['status' => 'active']);

        // Assert
        $this->assertTrue($result);
    }

    public function test_change_status_disallowed_transition_throws_exception()
    {
        // Arrange
        $project = new Project();
        $project->status = 'completed';
        
        // Assert
        $this->expectException(InvalidProjectStatusTransitionException::class);

        // Act
        $this->projectService->changeStatus($project, ['status' => 'active']);
    }

    public function test_prevent_completion_with_pending_invoices()
    {
        // Arrange
        $project = Mockery::mock(Project::class)->makePartial();
        $project->status = 'active';
        
        $invoiceQuery = Mockery::mock();
        $invoiceQuery->shouldReceive('whereIn')->with('status', ['pending', 'overdue'])->andReturnSelf();
        $invoiceQuery->shouldReceive('exists')->andReturn(true);
        
        $project->shouldReceive('invoices')->andReturn($invoiceQuery);

        // Assert
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Cannot complete project with pending or overdue invoices.");

        // Act
        $this->projectService->changeStatus($project, ['status' => 'completed']);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
