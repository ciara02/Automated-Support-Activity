@extends('layouts.base')
@section('content')
    <link href="{{ asset('assets/tab-activity/newproj.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/tab-point-system/point_system.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <div class="container" style="margin-top: 5%;">

        @if (session()->has('status'))
            <div class="alert alert-success alert-dismissible">
                {{ session()->get('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">

            <div class="card-header custom-background">
                MERIT AND DEMERIT FORM
            </div>

            <form method="POST" action="{{ route('tab-point-system.store') }}" required class="custom-style">

                @csrf
                <div class="card-body  ">
                    <div class="row">
                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="validationServer10" class="form-label">Author:</label>
                            <input type="text" class="form-control" id="validationServer10" name="author"
                                value="{{ Auth::user()->name }}" required readonly>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="validationServer12" class="form-label">Created On:</label>
                            <input type="text" class="form-control" id="validationServer12" name="createdDate"
                                value="{{ now()->format('Y-m-d') }}" required readonly>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2">

                            <label for="pointSystemDropdown" class="me-2">Type:</label>
                            <select class="form-control" id="pointSystemDropdown" name="type" aria-haspopup="true"
                                required aria-expanded="false" style="width: 200px;">
                                <option value="" selected>--Select Type--</option>
                                <option value="1">MERIT</option>
                                <option value="0">DEMERIT</option>
                            </select>

                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-4">
                            <label for="engineers" class="form-label">Who:</label>
                            <select class="form-control" id="engineers" name="engineer" required></select>

                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="form-group d-flex gap-2">
                                    <label for="exampleFormControlTextarea1"> Details:</label>
                                    <textarea class="form-control custom-box-size" name="details" id="detailsTextarea" rows="3" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body-radio">
                        <label for="pointSystemradiobutn" class="pointSystemradiobutn col-md-1 ">Severity:</label>
                        <div class="card-body-custom">
                            <div class="card-body-custom2 ">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="severity" id="exampleRadios1"
                                        required value="1" onclick="updatePoints(1, 50)">
                                    <label class="form-check-label" for="exampleRadios1">
                                        Level 1
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="severity" id="exampleRadios2"
                                        value="2" onclick="updatePoints(2, 100)">
                                    <label class="form-check-label" for="exampleRadios2">
                                        Level 2
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="severity" id="exampleRadios3"
                                        value="3" onclick="updatePoints(3, 150)">
                                    <label class="form-check-label" for="exampleRadios3">
                                        Level 3
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="severity" id="exampleRadios4"
                                        value="4" onclick="updatePoints(4, 200)">
                                    <label class="form-check-label" for="exampleRadios4">
                                        Level 4
                                    </label>
                                </div>
                            </div>
                            <div class="card-body-custom2">
                                <div class="textradiobtn">
                                    <h1 class="text-style" id="pointsDisplay1">(0.00) points</h1>
                                    <h1 class="text-style" id="pointsDisplay2">(00.00) amount</h1>
                                    <input type="hidden" id="hiddenSeverity" name="severity" value="">
                                    <input type="hidden" id="hiddenPoints" name="severityPoints" value="">
                                </div>
                            </div>
                        </div>
                        <div class="card-body custom-def col-md">
                            <div class="row">
                                <div class="form-group d-flex gap-2">
                                    <label for="defenseTextArea"> Defense:</label>
                                    <textarea class="form-control custom-box-size" name="defense" id="defenseTextArea" rows="3" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>




                </div>


                <div>
                    <div class="align-items-center gap-4" style="margin-top: 2%;">
                        <label for="validationServer10" class="form-label">Status:</label>
                        <h1 style="font-size: 15px; font-weight: bold;"></h1>
                    </div>
                </div>
        </div>

    </div>
    <div class="row mt-3 cancel justify-content-center d-flex gap-2">

        <a href="{{ route('tab-point-system.index') }}" class="btn btn-danger" style="width: fit-content"
            type="button">Cancel</a>

        <button class="btn btn-primary" style="width: fit-content" id="saveData"type="submit">Submit
            form</button>

    </div>
    </div>
    </form>


    @if (session('error'))
        <div class="alert alert-danger alert-dismissible">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Include jQuery before other scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="{{ asset('assets/tab-point-system/point_system_script.js') }}"></script>
@endsection
