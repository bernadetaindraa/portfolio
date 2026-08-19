@extends('layouts.app')

@section('title', 'Projects | Bernadeta')

@section('content')

<section class="pt-5">

    <div class="container">

        {{-- Heading --}}
        <div class="text-center mb-10">

            <p class="text-primary fw-semibold mb-2">
                MY WORK
            </p>

            <h1 class="fw-bold">
                All Projects
            </h1>

            <p class="text-secondary">
                A collection of projects I have worked on.
            </p>

        </div>


        {{-- Projects --}}
        <div class="row g-4">

            @foreach ($projects as $project)

                <div class="col-sm-6 col-lg-3">

                    <div class="card project-card border-0 shadow-sm h-100">

                        <img
                            src="{{ asset('images/' . $project['image']) }}"
                            class="card-img-top"
                            alt="{{ $project['title'] }}"
                            style="height: 200px; object-fit: cover;"
                        >

                        <div class="card-body d-flex flex-column">

                            <small class="text-primary fw-semibold">
                                {{ $project['category'] }}
                            </small>

                            <h5 class="fw-bold mt-2">
                                {{ $project['title'] }}
                            </h5>

                            <p class="text-muted small mb-3">
                                {{ $project['period'] }}
                            </p>

                            <p class="text-secondary small">
                                {{ $project['description'] }}
                            </p>


                            {{-- Technologies --}}
                            <div class="mb-4">

                                @foreach ($project['technologies'] as $technology)

                                    <span class="badge bg-dark me-1 mb-1">
                                        {{ $technology }}
                                    </span>

                                @endforeach

                            </div>


                            {{-- Buttons --}}
                            <div class="mt-auto">

                                @if ($project['github'])

                                    <a
                                        href="{{ $project['github'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-outline-dark btn-sm"
                                    >
                                        <i class="bi bi-github me-1"></i>
                                        GitHub
                                    </a>

                                @endif


                                @if ($project['demo'])

                                    <a
                                        href="{{ $project['demo'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-dark btn-sm"
                                    >
                                        <i class="bi bi-box-arrow-up-right me-1"></i>
                                        Demo
                                    </a>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>


        {{-- Back --}}
        <div class="text-center mt-5">

            <a
                href="{{ url('/') }}#projects"
                class="btn btn-outline-dark"
            >
                <i class="bi bi-arrow-left me-2"></i>
                Back to Portfolio
            </a>

        </div>

    </div>

</section>

@endsection