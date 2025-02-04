<div class="topbar">
	@if(session('logged_in'))
		<nav class="navbar navbar-expand-lg navbar-light bg-white shadow py-3">
			<div class="container">
				<a class="navbar-brand" href="{{ route('index') }}">
					<img src="{{ asset('images/logo-intidana.png') }}" alt="" class="img-fluid" style="max-width: 200px;">
				</a>
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse"
					data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
					aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse" id="navbarSupportedContent">
					<ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
						<li class="nav-item">
							<a class="nav-link" aria-current="page" href="{{ route('index') }}">Home</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" aria-current="page" href="{{ route('job') }}">Find Jobs</a>
						</li>
					</ul>
					<ul class="navbar-nav ms-auto mb-2 mb-lg-0">
						<li class="nav-item dropdown">
							@php
								$userId = session('user_id');
								$user = \App\Models\MUser::find($userId);
								$userImage = \App\Models\TImages::where('ti_user_id', $userId)->first();
								$profileImage = $userImage
									? asset('images/profile/' . $userImage->ti_url)
									: asset('images/default-profile.png');
							@endphp
							<a class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown" href="#"
								role="button" aria-haspopup="true" aria-expanded="false">
								<img src="{{ $profileImage }}" alt="avatar" class="rounded-circle img-fluid me-2"
									style="width: 35px; height: 35px;">
								<span class="fw-semibold me-1">{{ $user->mu_name ?? '' }}</span>
								<i class="mdi mdi-chevron-down"></i>
							</a>
							<ul class="dropdown-menu dropdown-menu-end">
								@php
									$userRole = session('user_role');
									$userVerify = session('user_verify');
								@endphp
								@if($userRole !== 'RL3')
									<li>
										<a class="dropdown-item" href="{{ route('dashboard') }}">
											<i class="ti ti-user font-16 me-2"></i> Dashboard
										</a>
									</li>
								@endif
								@if($userRole == 'RL3' && $userVerify == 1 || $userRole !== 'RL3')
								<li><a class="dropdown-item" href="{{ route('profile') }}">
										<i class="ti ti-user font-16 me-2"></i> Profile</a></li>
								<li>
									<hr class="dropdown-divider">
								</li>
								@endif
								<li>
									<form id="logout-form" action="{{ route('logout') }}" method="POST">
										@csrf
										<button type="submit" class="dropdown-item">
											<i class="ti ti-power font-16 me-2"></i> Logout
										</button>
									</form>
								</li>
							</ul>
						</li>
					</ul>
				</div>
			</div>
		</nav>
	@else
		<nav class="navbar navbar-expand-lg navbar-light bg-white shadow py-3">
			<div class="container">
				<a class="navbar-brand" href="{{ route('index') }}">
					<img src="{{ asset('images/logo-intidana.png') }}" alt="" class="img-fluid" style="max-width: 200px;">
				</a>
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse"
					data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
					aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse" id="navbarSupportedContent">
					<ul class="navbar-nav ms-0 ms-sm-0 me-auto mb-2 mb-lg-0 ms-lg-4">
						<li class="nav-item">
							<a class="nav-link" aria-current="page" href="{{ route('index') }}">Home</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" aria-current="page" href="{{ route('job') }}">Find Jobs</a>
						</li>
					</ul>
					<a class="btn btn-outline-primary me-2" href="{{ route('login') }}" type="submit">Login</a>
				</div>
			</div>
		</nav>
	@endif
</div>