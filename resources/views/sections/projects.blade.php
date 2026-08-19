{{-- PROYEK --}}
<section id="projects" class="projects-section">
    <div class="container position-relative">

        {{-- HEADING --}}
        <div class="text-center projects-heading">
            <p class="section-label">
                KARYA SAYA
            </p>

            <h2>
                Proyek Unggulan<span>.</span>
            </h2>

            <p>
                Beberapa karya digital yang pernah saya bangun dan kembangkan.
            </p>
        </div>


        {{-- PROJECT CARDS --}}
        <div class="row g-4">

            @foreach (array_slice($projects, 0, 4) as $project)

                <div class="col-sm-6 col-lg-3 d-flex">

                    {{-- CARD --}}
                    <div class="project-card-modern w-100 d-flex flex-column">

                        {{-- IMAGE --}}
                        <div class="project-image-wrapper">

                            <img
                                src="{{ asset('images/' . $project['image']) }}"
                                alt="{{ $project['title'] }}"
                                class="project-image"
                            >

                            <span class="project-category">
                                {{ $project['category'] }}
                            </span>

                        </div>


                        {{-- CONTENT --}}
                        <div class="project-content d-flex flex-column flex-grow-1">

                            {{-- PERIOD --}}
                            <div class="project-period">
                                <i class="bi bi-calendar3"></i>
                                {{ $project['period'] }}
                            </div>


                            {{-- TITLE --}}
                            <h5>
                                {{ $project['title'] }}
                            </h5>


                            {{-- DESCRIPTION --}}
                            <p class="project-description">
                                {{ $project['description'] }}
                            </p>


                            {{-- TECHNOLOGIES --}}
                            <div class="project-tech">

                                @foreach ($project['technologies'] as $technology)
                                    <span>
                                        {{ $technology }}
                                    </span>
                                @endforeach

                            </div>


                            {{-- ACTION --}}
                            <div class="project-actions mt-auto">

                                @if ($project['github'])
                                    <a
                                        href="{{ $project['github'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="project-btn github"
                                    >
                                        <i class="bi bi-github"></i>
                                        <span>GitHub</span>
                                    </a>
                                @endif

                                @if ($project['demo'])
                                    <a
                                        href="{{ $project['demo'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="project-btn demo"
                                    >
                                        <span>Demo</span>
                                        <i class="bi bi-arrow-up-right"></i>
                                    </a>
                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>


        {{-- VIEW ALL --}}
        <div class="text-center mt-5">

            <a
                href="{{ route('projects') }}"
                class="view-all-projects"
            >
                Lihat semua proyek
                <i class="bi bi-arrow-up-right"></i>
            </a>

        </div>

    </div>
</section>