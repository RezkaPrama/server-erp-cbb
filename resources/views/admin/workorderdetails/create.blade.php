@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
  
        <div class="mb-13 text-center">
            <h1 class="mb-3">Edit Work Order Details</h1>
        </div>

        @foreach ($t_work_order_details as $t_work_order_details )
            
     
            <form action="{{ route('knitting.change', $t_work_order_details->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <span class="required d-block text-start ms-1">Qty Plan</span>
                    <input type="number" name="qty_plan" value="{{ $t_work_order_details->qty_plan }}" class="form-control" id="qty_plan">
                </div>

                <div class="mb-3">
                    <span class="required d-block text-start ms-1">BS A Qty</span>
                    <input type="number" class="form-control" id="bs_a_qty" name="bs_a_qty" value="{{ $t_work_order_details->bs_a_qty }}">
                </div>

                <div class="mb-3">
                    <span class="required d-block text-start ms-1">BS C Qty</span>
                    <input type="number" class="form-control" id="bs_c_qty" name="bs_c_qty" value="{{ $t_work_order_details->bs_c_qty }}">
                </div>

                <div class="mb-3">
                    <span class="required d-block text-start ms-1">Majun Gram</span>
                    <input type="number" class="form-control" id="majun_gram" name="majun_gram" value="{{ $t_work_order_details->majun_gram }}">
                </div>

                    <div class="col-12 d-flex justify-content-start">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Ubah </button>
                        <a href="{{ url('/admin/knitting_show') }}" class="btn btn-warning"><i class="fa fa-undo"></i> Kembali </a>
                    </div>

              </form>
              @endforeach
</div>
@endsection


