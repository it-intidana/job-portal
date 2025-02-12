<div class="col-md-4 col-lg-3 sidebar mb-4">
    <div class="card border-bottom-primary border-left-primary shadow p-4">
        <div class="mb-4">
            <h2>Keywords</h2>
            <input type="text" placeholder="Keywords" class="form-control">
        </div>

        <div class="mb-4">
            <h2>Category</h2>
            <select name="category" id="category" class="form-control">
                <option value="">Select Category</option>
                @foreach($categorys as $category)
                    <option value="{{ $category->pc_fieldcd }}">
                        {{ $category->pc_descrip }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <h2>Job Type</h2>
            @foreach($jobTypes as $jobType)
                <div class="form-check mb-2">
                    <input class="form-check-input" name="job_type[]" type="checkbox" value="{{ $jobType->pc_fieldcd }}"
                        id="jobType{{ $jobType->pc_fieldcd }}">
                    <label class="form-check-label" for="jobType{{ $jobType->pc_fieldcd }}">
                        {{ $jobType->pc_descrip }}
                    </label>
                </div>
            @endforeach
        </div>


        <div class="mb-4">
            <h2>Experience</h2>
            <select name="experience" id="experience" class="form-control">
                <option value="">Select Experience</option>
                @foreach($experiences as $experience)
                    <option value="{{ $experience->pc_fieldcd }}">
                        {{ $experience->pc_descrip }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="d-grid">
            <a href="{{ route('job') }}" class="btn btn-primary btn-lg">Search</a>
        </div>
    </div>
</div>