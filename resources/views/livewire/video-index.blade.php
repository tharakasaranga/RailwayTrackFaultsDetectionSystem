<div class="page-shell" wire:poll.5s>
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Inspection history</div>
            <h1 class="page-title">Analysis results</h1>
            <p class="page-description">Review video inspections, processing status, and saved results.</p>
        </div>
        <a href="{{ route('videos.upload') }}" class="btn btn-primary rounded-pill px-4 py-2">
            + Analyze a video
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Video Name</th>
                            <th>Model</th>
                            <th>Status</th>
                            <th>Uploaded Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($videos as $video)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-break">{{ $video->original_name }}</div>
                                    <small
                                        class="text-muted">{{ number_format(($video->file_size ?? 0) / 1024 / 1024, 2) }}
                                        MB</small>
                                </td>
                                <td class="text-nowrap">{{ $video->model_name ?? 'YOLOv8' }}</td>
                                <td>
                                    <span
                                        class="badge {{ $video->status === 'completed' ? 'bg-success' : ($video->status === 'failed' ? 'bg-danger' : ($video->status === 'processing' ? 'bg-warning text-dark' : 'bg-secondary')) }} rounded-pill px-3">
                                        {{ ucfirst($video->status) }}
                                    </span>
                                </td>
                                <td class="text-nowrap">{{ $video->created_at->format('M j, Y · H:i') }}</td>
                                <td>
                                    <a href="{{ route('videos.show', $video) }}"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        View details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No video records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
