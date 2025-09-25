<div class="row">

    <!-- Input Kode -->
    <div class="col-md-4">
        <label for="code">Kode <span class="text-danger">*</span></label>
        <div class="input-group mb-3">
            <input type="text" name="code" id="code" class="form-control" value="{{ $latestCode }}" readonly>
        </div>
    </div>

    <!-- Input Tanggal Mulai-->
    <div class="col-md-4">
        <label for="tanggal">Tanggal Mulai <span class="text-danger">*</span></label>
        <input type="date" name="date" value="{{ old('date') }}" id="date" class="form-control">
    </div>

    <!--Input Perkiraan Tanggal Selesai-->
    <div class="col-md-4">
        <label for="tanggal">Perkiraan Tanggal Selesai <span class="text-danger">*</span></label>
        <input type="date" name="planned_date" value="{{ old('planned_date') }}" id="planned_date" class="form-control">
    </div>

</div>