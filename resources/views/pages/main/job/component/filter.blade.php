<div class="col-md-4 col-lg-3 sidebar mb-4">
    <div class="card border-bottom-primary border-left-primary shadow p-4">
        <div class="mb-4">
            <h2>Keywords</h2>
            <input type="text" placeholder="Keywords" class="form-control">
        </div>

        <div class="mb-4">
            <h2>Category</h2>
            <select name="category" id="category" class="form-control">
                <option value="">Select a Category</option>
                <option value="">Engineering</option>
                <option value="">Accountant</option>
                <option value="">Information Technology</option>
                <option value="">Fashion designing</option>
            </select>
        </div>

        <div class="mb-4">
            <h2>Job Type</h2>
            <div class="form-check mb-2">
                <input class="form-check-input " name="job_type" type="checkbox" value="1" id="">
                <label class="form-check-label " for="">Full Time</label>
            </div>

            <div class="form-check mb-2">
                <input class="form-check-input school-section" name="job_type" type="checkbox" value="1" id="">
                <label class="form-check-label " for="">Part Time</label>
            </div>

            <div class="form-check mb-2">
                <input class="form-check-input school-section" name="job_type" type="checkbox" value="1" id="">
                <label class="form-check-label " for="">Freelance</label>
            </div>

            <div class="form-check mb-2">
                <input class="form-check-input school-section" name="job_type" type="checkbox" value="1" id="">
                <label class="form-check-label " for="">Remote</label>
            </div>
        </div>

        <div class="mb-4">
            <h2>Experience</h2>
            <select name="category" id="category" class="form-control">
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