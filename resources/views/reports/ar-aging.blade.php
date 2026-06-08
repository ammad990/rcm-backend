<table>
    <thead>
        <tr>
            <th style="font-weight: bold; font-size: 14px; height: 20px">AR Aging ({{$exported_at}} CST)</th>
            <th></th>
            <th></th>
            <th></th>
            <th><a href="http://www.arproactive.com">Powered by {{env('POWERED_BY')}} Workflows Automation</a></th>
            <th></th>
        </tr>
        <tr>
            <th>Facility selected: {{$facilities}}</th>
        </tr>
        <tr></tr>
        <tr>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Facility Name</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 20px">Patient</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center;">ID</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Payer Desc</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 15px">Payer type</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 15px">Insurance</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 15px">Total</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 25px">Workflow</th>
            @if(isset($data[0]))
                @if($data[0]->bucket_subTotal)
                    <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 15px">Buckets Subtotal</th>
                @endif
            @endif
            @foreach($headers as $bucket_name => $date)
                <!-- Need to add logic here to concat + sign after 360 and 690 -->
                <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 15px">{{ucfirst(str_replace('_', ' ', $bucket_name))}}{{$bucket_name != 'bucket_690' ? '' : '+'}} <br>{{$date}}</th>
            @endforeach
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 15px">Admit Date</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 15px">DC Date</th>
            @for($i = 1; $i < $maxNote; $i++)
                <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 50px">Note{{$i}}</th>
                <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 20px">Note{{$i}} author</th>
                <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 20px">Note{{$i}} type</th>
                <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 15px">Note{{$i}} date</th>
            @endfor
        </tr>
    </thead>
    <tbody>
    @php $maxBalanceTotal = $data->max('balance_total') @endphp
    @foreach($data as $item)
        <tr>
            <td>{{$item->facility_name}}</td>
            <td style="font-weight: bold">{{$item->resident_last_name}}, {{$item->resident_first_name}}</td>
            <td style="text-align: left">{{$item->import_resident_id}}</td>
            <td>{{$item->payer_desc}}</td>
            <td>{{$item->payer_type_name}}</td>
            <td>{{$item->balances_insurance_co}}</td>
            @php $colorPart = 255 - (255 * $item->balance_total / $maxBalanceTotal) @endphp
            <td style="text-align: center; background-color: {{ $item->balance_total > 0 ? sprintf('#%02x%02x%02x', 255, 204, $colorPart) : '#ffffff'}}">{{$item->balance_total}}</td>
{{--            <td style="text-align: center; background-color: {{ $item->balance_total > 0 ? sprintf('#%02x%02x%02x', 255, 204, $colorPart) : '#ffffff'}}"> ${{number_format($item->balance_total, 2, '.', ',')}}</td>--}}
            <td style="background-color: #0095ff; font-weight: bold; text-align: left; color: #ffffff;">{{$item->workflow_name}}</td>
            @if($data[0]->bucket_subTotal)
            <td style="text-align: center;">{{ $item->bucket_subTotal != 0 ? $item->bucket_subTotal : '-'}}</td>
            @endif
            @foreach($headers as $bucket_name => $date)
                <td style="text-align: center;
                background-color: {{ $item->bucket_details && $item->bucket_details->where('bucket_name_current', $bucket_name)->count() ?
                $item->bucket_details->where('bucket_name_current', $bucket_name)->first()->color : ''}}">
                {{ $item->{'balance_'.$bucket_name} != 0 ? $item->{'balance_'.$bucket_name} : '-'}}
                </td>
            @endforeach
            <td style="text-align: center">{{ $item->resident_admit ? date('m/d/Y', strtotime($item->resident_admit)) : ''}}</td>
            <td style="text-align: center">{{ $item->resident_discharged_date ? date('m/d/Y', strtotime($item->resident_discharged_date)) : ''}}</td>
            @if($item->notes->count())
                @foreach ($item->notes as $note)
                    @if ($note->category == 'EMR Notes')
                        <td>{{Util::remove_tags($note->note)}}</td>
                        <td>{{$note->created_by}}</td>
                    @endif
                    @if ($note->category == 'Bucket Notes')
                        <td>{{Util::remove_tags($note->note)}}</td>
                        <td>{{$note->created_by}}</td>
                        <td>{{$note->category}} ({{$headers[$note->bucket_name_current]}})</td>
                    @endif
                    @if ($note->category == 'Resident Notes' || $note->category == 'Balance Notes')
                        <td>{{Util::remove_tags($note->message)}}</td>
                        <td>{{$note->first_name}} {{$note->last_name}}</td>
                    @endif

                    @if ($note->category != 'Bucket Notes')
                        <td>{{$note->category}}</td>
                    @endif
                <td>{{$note->created_at ? date('n/j/Y H:i', strtotime($note->created_at)) : ''}}</td>
                @endforeach
            @endIf
        </tr>
    @endforeach
    </tbody>
</table>
