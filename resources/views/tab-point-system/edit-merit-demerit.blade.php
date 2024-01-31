@extends('layouts.base')
@section('content')
    <link href="{{ asset('assets/tab-activity/newproj.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <div class="container" style="margin-top: 5%;">
        <div class="card">
            <div class="card-header">
                MERIT AND DEMERIT FORM
            </div>
            <div class="card-body">
                <form id="editform" action="{{ route('tab-point-system.editMeritDemerit', ['id' => $record->id]) }}"
                    method="POST" onsubmit="return false;">
                    @csrf


                    <div class="row">
                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="validationServer10" class="form-label">Author:</label>
                            <input type="text" class="form-control" id="validationServer10"
                                value="{{ Auth::user()->name }}" required readonly>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="validationServer12" class="form-label">Created On:</label>
                            <input type="text" class="form-control" id="validationServer12"
                                value="{{ now()->format('Y-m-d') }}" required readonly>
                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2">


                            <label for="pointSystemDropdown" class="me-2">Type:</label>
                            <select class="form-control" id="pointSystemDropdown" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false" style="width: 200px;">
                                <option value="Merit" {{ $record->type == 1 ? 'selected' : '' }}>MERIT</option>
                                <option value="Demerit" {{ $record->type == 0 ? 'selected' : '' }}>DEMERIT</option>
                            </select>

                        </div>

                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label for="engineers" class="form-label">Who:</label>
                            <input type="text" name="engineers" class="form-control" value="{{ $record->engineer }}">

                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1"> Details:</label>
                                    <input type="text" name="details" class="form-control"
                                        value="{{ $record->details }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body-radio">
                        <label for="pointSystemradiobutn" class="pointSystemradiobutn">Severity:</label>
                        <div class="card-body-custom">
                            <div class="card-body-custom2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="levels" id="exampleRadios1"
                                        value="option1" onclick="updatePoints(1, 50)"
                                        {{ $record->points == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="exampleRadios1">
                                        Level 1
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="levels" id="exampleRadios2"
                                        value="option2" onclick="updatePoints(2, 100)"
                                        {{ $record->points == 2 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="exampleRadios2">
                                        Level 2
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="levels" id="exampleRadios3"
                                        value="option3" onclick="updatePoints(3, 150)"
                                        {{ $record->points == 3 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="exampleRadios3">
                                        Level 3
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="levels" id="exampleRadios4"
                                        value="option4" onclick="updatePoints(4, 200)"
                                        {{ $record->points == 4 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="exampleRadios4">
                                        Level 4
                                    </label>
                                </div>
                            </div>
                            <div class="card-body-custom2">
                                <div class="textradiobtn">
                                    <h1 class="text-style" id="pointsDisplay1">({{ $record->points }}.00) points</h1>
                                    <h1 class="text-style" id="pointsDisplay2">({{ $record->amount }}.00) amount</h1>
                                </div>
                            </div>
                        </div>


                        <div class="card-body">
                            <div class="row">
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1"> Defense:</label>
                                    <input type="text" name="defense" class="form-control"
                                        value={{ $record->defense }}>
                                </div>
                            </div>
                        </div>

                    </div>


                    <div>
                        <div class="col-md-4 d-flex align-items-center gap-2" style="margin-top: 2%;">
                            <label for="validationServer10" class="form-label">Status:</label>
                            <h1 style="font-size: 15px; font-weight: bold;">{{ $record->status }}</h1>
                        </div>
                    </div>

                    <div class="row mt-3 cancel justify-content-center d-flex gap-2">

                        <button class="btn btn-danger" style="width: fit-content" id="back"
                            type="button">Back</button>

                        <button class="btn btn-primary" style="width: fit-content" id="edit"
                            type="button">Edit</button>

                        <button class="btn btn-primary" style="width: fit-content" id="save" type="submit"
                            disabled>Save</button>

                    </div>
                </form>
            </div>




        </div>





    </div>


    </div>

    </div>
    </div>


    <!-- Include jQuery before other scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <!-- Include DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- Include DataTables Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="{{ asset('assets/tab-point-system/point_system_script.js') }}"></script>
@endsection
