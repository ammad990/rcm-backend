<table>
    <thead>
    <tr>
        <th style="font-weight: bold; font-size: 14px; height: 20px">Company Positions ({{$exported_at}} CST)</th>
        <th></th>
        <th><a href="http://www.arproactive.com">Powered by {{env('POWERED_BY')}} Workflows Automation</a></th>
        <th></th>
    </tr>
    <tr></tr>
    <tr>
        <th>• This report tells you which Staff member is in each Position at each Facility.  Facilities are listed in the left most column.  Positions are listed in the column headings.</th>
    </tr>
    <tr>
        <th>• Look for cells that say "None".  This means no Staff member is in that Position.  Then go back to the Users screen to assign a Staff member to those empty Positions so that get Tasks get correctly assigned.</th>
    </tr>
    <tr></tr>
    <tr>
        <th style="background-color: #edf1f7; font-weight: bold; text-align: left; width: 35px">Facility</th>
        @foreach($data as $item)
            <th style="background-color: #edf1f7; font-weight: bold; text-align: left; width: 50px">{{$item->position_name}}</th>
        @endforeach
    </tr>
    </thead>
    <tbody>
        @php $countFacilities = $data->count() ? $data->first()->facilities->count() : 0; @endphp
        @for($facilityIndex = 0; $facilityIndex < $countFacilities;  $facilityIndex++)
            <tr>
                @foreach($data as $key => $item)
                        @if($key == 0)
                            <td><b>{{$item->facilities[$facilityIndex]->name}} {{$item->facilities[$facilityIndex]->code ? ' ('.$item->facilities[$facilityIndex]->code.')' : ''}}</b></td>
                        @endif
                        @if(empty($item->facilities[$facilityIndex]->users))
                            <td style="color: #dc3545; font-weight: bold; text-align: center;">None</td>
                        @else
                            <td>{{$item->facilities[$facilityIndex]->users}}</td>
                        @endif
                @endforeach
            </tr>
        @endfor
    </tbody>
</table>
