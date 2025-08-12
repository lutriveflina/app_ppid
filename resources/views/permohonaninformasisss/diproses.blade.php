@extends('layouts.app')

@section('content')
<section id="multiple-column-form">
    <div class="row match-height">
        <div class="col-12">
            @if ($message = Session::get('success'))
                <div class="alert alert-success alert-block">
                    <button type="button" class="close" data-dismiss="alert">×</button> 
                    <strong>{{ $message }}</strong>
                </div>
            @endif
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Permohonan Diproses</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table zero-configuration" id="permohonaninformasisss" width="100%">
                                <thead class="text-center">
                                    <tr>
                                        <th width="5px">No</th>
                                        <th>NO. PENDAFTARAN</th>
                                        <th>SKPD</th>
                                        <th>TGL. DIBUAT</th>
                                        <th>STATUS</th>
                                        <th>TGL. DIUBAH</th>
                                        <!-- <th>COUNTDOWN</th> -->
                                        <th width="150px">Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script>

        var table = $('#permohonaninformasisss').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('permohonaninformasisss.diproses') }}",
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                {data: 'noPendaftaran', name: 'noPendaftaran'},
                {data: 'skpd', name: 'skpd'},
                {data: 'created_at', name: 'created_at'},
                {data: 'status', name: 'status'},
                {data: 'updated_at', name: 'updated_at'},
                // {data: 'countdown', name: 'countdown'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });
    </script>
    <script>
      
        function CountDownTimer(start, id)
        {
            console.log('start', start);
            console.log('id', id);
            
            var start = new Date(start);
            var end = new Date().addDays(10);
            var _second = 1000;
            var _minute = _second * 60;
            var _hour = _minute * 60;
            var _day = _hour * 24;
            var timer;
            function showRemaining() {
                var distance = end - start;
                if (distance < 0) {

                    clearInterval(timer);
                    document.getElementById('countdown_'+id).innerHTML = '<b>SUDAH BERAKHIR</b> ';
                    return;
                }
                var days = Math.floor(distance / _day);
                var hours = Math.floor((distance % _day) / _hour);
                var minutes = Math.floor((distance % _hour) / _minute);
                var seconds = Math.floor((distance % _minute) / _second);

                document.getElementById(id).innerHTML = days + 'days ';
                document.getElementById(id).innerHTML += hours + 'hrs ';
                document.getElementById(id).innerHTML += minutes + 'mins ';
                document.getElementById(id).innerHTML += seconds + 'secs';
                document.getElementById(id).innerHTML +='<h2>BELUM BERAKHIR</h2>';
            }
            timer = setInterval(showRemaining, 1000);
            document.getElementById('countdown_'+id).innerHTML = timer;
        }
    </script>
@endpush