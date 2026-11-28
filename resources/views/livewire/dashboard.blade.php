<div class="page-shell">
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Overview</div>
            <h1 class="page-title">Railway inspection dashboard</h1>
            <p class="page-description">A clear view of your track inspections, processing activity, and detected faults.</p>
        </div>
        <a href="{{ route('videos.upload') }}" class="btn btn-primary rounded-pill px-4 py-2">Analyze a video</a>
    </div>

    {{-- Metrics Grid --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card metric-card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="metric-label">Total videos</span>
                            <div class="metric-value">{{ number_format($totalVideos) }}</div>
                        </div>
                        <span class="metric-icon" aria-hidden="true">
                            <i class="fa-solid fa-film" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card metric-card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="metric-label">Completed</span>
                            <div class="metric-value text-success">{{ number_format($completedVideos) }}</div>
                        </div>
                        <span class="metric-icon text-success" aria-hidden="true">
                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card metric-card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="metric-label">Processing</span>
                            <div class="metric-value text-warning">{{ number_format($processingVideos) }}</div>
                        </div>
                        <span class="metric-icon text-warning" aria-hidden="true">
                            <i class="fa-solid fa-clock" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card metric-card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="metric-label">Detected defects</span>
                            <div class="metric-value text-danger">{{ number_format($totalDetections) }}</div>
                        </div>
                        <span class="metric-icon text-danger" aria-hidden="true">
                            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="section-title mb-0">Recent track analyses</h2>
                <a href="{{ route('videos.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Video File</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentVideos as $video)
                            <tr>
                                <td class="fw-semibold text-break">{{ $video->original_name }}</td>
                                <td>
                                    <span class="badge {{ $video->status === 'completed' ? 'bg-success' : ($video->status === 'processing' ? 'bg-warning text-dark' : 'bg-secondary') }} rounded-pill px-3">
                                        {{ ucfirst($video->status) }}
                                    </span>
                                </td>
                                <td class="text-nowrap">{{ $video->created_at->format('M j, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">No analysis tasks yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>