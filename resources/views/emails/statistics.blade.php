@component('mail::message', ['hideBorders' => true, 'centeredFooter' => true, 'noPaddingContent' => true])
    <span style="display: none !important; visibility: hidden; opacity: 0; color: transparent; height: 0; width: 0; display: none; font-size: 1px; line-height: 1px; max-height: 0px; max-width: 0px; overflow: hidden; mso-hide: all;">
        AR ($) Total ${{number_format($ARTotalSum['balanceTotalSum'],2)}}. Complete Workfows ${{number_format($ARTotalSum['completeWorkflowsBalanceTotalSum'],2)}}. Incomplete Workfows (Tasks Ontime) ${{number_format($ARTotalSum['incompleteOntimeWorkflowsBalanceTotalSum'],2)}}. Incomplete Workfows (Tasks Overdue) ${{number_format($ARTotalSum['incompleteOverdueWorkflowsBalanceTotalSum'],2)}}. No Workfows ${{number_format($ARTotalSum['balancesWithoutWorkflowsTotalSum'],2)}}
    </span>
    <!--[if mso]>
    <center>
    <table cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td width="570">
    <![endif]-->
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin: 0 auto; border-collapse: collapse; max-width: 570px; background-color: #ffffff;">
        <tbody cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td>
                <table width="100%"  cellpadding="0" cellspacing="0" border="0" role="presentation">
                    <tr>
                        <th  width="33%" style="font-size: 25px;padding:10px;text-align: left;">Dashboard</th>
                        <th  width="33%" style="font-size: 12px;padding:10px;text-align: center;">as of {{$date}}</th>
                        <th  width="33%" style="font-size: 12px;padding:10px;text-align: center;">All your Facilities (see list below)</th>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding: 10px;border-top: 2px solid #dbe1e8;">
                <table width="100%"  cellpadding="0" cellspacing="0" role="presentation" style="text-align: left;padding: 0 24px;">
                    <tr>
                        <td colspan="2" style="padding: 5px; font-size: 14px;">Complete Workflows</td>
                        <td style="padding: 5px; font-size: 14px;text-align: right;">${{number_format(ceil($ARTotalSum['completeWorkflowsBalanceTotalSum']),0)}}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 5px; font-size: 14px;">Incomplete Workflows with Tasks Ontime</td>
                        <td style="padding: 5px; font-size: 14px;text-align:right" >${{number_format(ceil($ARTotalSum['incompleteOntimeWorkflowsBalanceTotalSum']),0)}}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 5px; font-size: 14px;">Incomplete Workflows with Tasks Overdue</td>
                        <td style="padding: 5px; font-size: 14px;text-align:right" >${{number_format(ceil($ARTotalSum['incompleteOverdueWorkflowsBalanceTotalSum']),0)}}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 5px; font-size: 14px;">No Workflows</td>
                        <td style="padding: 5px; font-size: 14px;text-align:right">${{number_format(ceil($ARTotalSum['balancesWithoutWorkflowsTotalSum']),0)}}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 5px;">
                            <b style="font-size: 14px;">AR($) Total</b>
                        </td>
                        <td  style="padding: 5px;text-align: right" >
                            <b style="font-size: 14px;">${{number_format(ceil($ARTotalSum['balanceTotalSum']),0)}}</b>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding: 0 40px;">
                <p  style="width: 100%;height: 1px;line-height: 1;font-size: 1px;border-bottom: 1px solid #cecece;">&nbsp;</p>
            </td>
        </tr>
        <tr>
            <td>
                <table width="100%"  cellpadding="0" cellspacing="0" role="presentation">
                    @foreach($charts as $key => $value)
                        @if($loop->index <= 5)
                            <tr>
                                <td style="font-size: 0; padding: 35px 40px">
                                    <img src="{{$value}}" alt="{{$key}}" width="100%" >
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0 40px">
                                    <p style="width: 100%;height: 1px;line-height: 1;font-size: 1px;border-bottom: 1px solid #cecece;">&nbsp;</p>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding: 35px 40px">
                <table width="100%"  cellpadding="0" cellspacing="0" role="presentation"
                       style="text-align: center; font-size: 14px">
                    <tr>
                        <th style="padding: 10px" colspan="6">Completed Tasks per Week (count)</th>
                    </tr>
                    <tr>
                        <th style="padding: 5px; font-size: 14px;border: 1px solid #c3c2c2;background-color: #ecf0f6;"></th>
                        <th style="padding: 5px; font-size: 14px;border: 1px solid #c3c2c2;background-color: #ecf0f6;">Total Completed</th>
                        <th style="padding: 5px; font-size: 14px;border: 1px solid #c3c2c2;background-color: #ecf0f6;">This week</th>
                        <th style="padding: 5px; font-size: 14px;border: 1px solid #c3c2c2;background-color: #ecf0f6;">1 week ago</th>
                        <th style="padding: 5px; font-size: 14px;border: 1px solid #c3c2c2;background-color: #ecf0f6;">2 week ago</th>
                        <th style="padding: 5px; font-size: 14px;border: 1px solid #c3c2c2;background-color: #ecf0f6;">3 week ago</th>
                    </tr>
                    @php
                        $myColors = [
                            10 => '#F07526',
                            20 => '#F28A48',
                            30 => '#F59B62',
                            40 => '#FAC567',
                            50 => '#E8E16B',
                            60 => '#E7E06B',
                            70 => '#D0DA6A',
                            80 => '#9ACA68',
                            90 => '#84C366',
                            100 => '#5FB566',
                        ];
                    @endphp
                    @foreach($countTasksByUsers as $key => $value)
                        <tr>
                            <td style="padding: 5px; font-size: 14px; border: 1px solid #c3c2c2; text-align: left">{{$value->last_name}}, {{$value->first_name}}</td>
                            <td style="padding: 5px; font-size: 14px; border: 1px solid #c3c2c2">{{$value->count_tasks->total}}</td>
                            <td style="padding: 5px; font-size: 14px; background-color: {{$myColors[$value->count_tasks->max_count > 0 ? (ceil(($value->count_tasks->period_0 * 100 / $value->count_tasks->max_count) / 10) * 10) : 10]}}">{{$value->count_tasks->period_0}}</td>
                            <td style="padding: 5px; font-size: 14px; background-color: {{$myColors[$value->count_tasks->max_count > 0 ? (ceil(($value->count_tasks->period_1 * 100 / $value->count_tasks->max_count) / 10) * 10) : 10]}}">{{$value->count_tasks->period_1}}</td>
                            <td style="padding: 5px; font-size: 14px; background-color: {{$myColors[$value->count_tasks->max_count > 0 ? (ceil(($value->count_tasks->period_2 * 100 / $value->count_tasks->max_count) / 10) * 10) : 10]}}">{{$value->count_tasks->period_2}}</td>
                            <td style="padding: 5px; font-size: 14px; background-color: {{$myColors[$value->count_tasks->max_count > 0 ? (ceil(($value->count_tasks->period_3 * 100 / $value->count_tasks->max_count) / 10) * 10) : 10]}}">{{$value->count_tasks->period_3}}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="6" style="padding: 10px; font-size: 12px;">
                            Only the top 10 Users are displayed. Login to the <a style="font-size: 12px;" href="{{env('APP_CLIENT_URL').'/pages/dashboard'}}">Dashboard</a> to see all Users
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding: 0px 40px;">
                <p style="width: 100%;height: 1px;line-height: 1;font-size: 1px;border-bottom: 1px solid #cecece;">&nbsp;</p>
            </td>
        </tr>
        <tr>
            <td>
                <table width="100%"  cellpadding="0" cellspacing="0" role="presentation">
                    @foreach($charts as $key => $value)
                        @if($loop->index > 5)
                            <tr>
                                <td style="font-size: 0; padding: 35px 40px">
                                    <img src="{{$value}}" alt="{{$key}}" width="100%">
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 0px 40px;">
                                    <p style="width: 100%;height: 1px;line-height: 1;font-size: 1px;border-bottom: 1px solid #cecece;">&nbsp;</p>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table width="100%"  cellpadding="0" cellspacing="0" role="presentation">
                    <tr>
                        <td style="padding: 35px 40px">
                            <h1 style="color: #131313;">Facilities that make up the Dashboard totals above</h1>
                            <h3 style="line-height: 1.5; font-weight: 500;color: #6b6b6b;" >
                                @foreach($facilities as $value)
                                    {{$value->name}} ({{$value->code}}) @if(!$loop->last),@endif
                                @endforeach
                            </h3>
                            <ul style="color: #6b6b6b;">
                                <li>These are the Facilies you have access to on the AR Proactive Dashboard</li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <td  style="padding: 15px 40px;background-color: #ecf0f6;">
                            <p style="font-size: 1px">&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 51px 40px 10px 40px">
                            <h1 style="color: #131313;" style="text-transform: uppercase; margin-bottom: 15px">HOW TO READ THE DASHBOARD</h1>
                            <h2 style="color: #131313; display: inline-block;border-bottom: 1px solid #cecece;padding-bottom: 5px;" style="margin-bottom: 15px">AR Total Blocks</h2>
                            <h3 style="margin: 0 0 8px 40px;color: #6b6b6b;">AR ($) Total</h3>
                            <ul style="margin: 8px 0 30px 50px;color: #6b6b6b;">
                                <li>This is the sum of the balances in the AR Aging report ("Total" column) from PointClickCare.</li>
                                <li>It excludes amounts less than $0.00.</li>
                                <li>This AR Total is updated every ~30 mins (as are all the AR amounts on the Dashboard). The last update time is shown above.</li>
                            </ul>
                            <h3 style="margin: 0 0 8px 40px;color: #6b6b6b;">Completed Workfows</h3>
                            <ul style="margin: 8px 0 30px 50px;color: #6b6b6b;">
                                <li >These are balances with Workfows whose Tasks are all marked as "Done" (or "Not needed"). Or balances where we are simply waiting for payment, and so there are no Tasks to complete.</li>
                                <li>This amount is updated anytime a User marks all Tasks as "Done".</li>
                            </ul>
                            <h3  style="margin: 0 0 8px 40px;color: #6b6b6b;">Incomplete Workfows with Tasks Ontime</h3>
                            <ul style="margin: 8px 0 30px 50px;color: #6b6b6b;">
                                <li>These are balances with Workfows whose Tasks are <b style="font-size: 14px">in progress</b> (i.e. Working status), and all the Tasks are <b style="font-size: 14px">ontime</b> (i.e. it's <b style="font-size: 14px">before</b> the Task's Due Date).</li>
                            </ul>
                            <h3 style="margin: 0 0 8px 40px;color: #6b6b6b;">Incomplete Workfows with Tasks Overdue</h3>
                            <ul style="margin: 8px 0 30px 50px;color: #6b6b6b;">
                                <li>These are balances with Workfows whose Tasks are <b style="font-size: 14px">in progress</b> (i.e. Working status), and some Tasks are <b style="font-size: 14px">overdue</b> (i.e. it's <b style="font-size: 14px">after</b> the Task's Due Date).</li>
                            </ul>
                            <h3 style="margin: 0 0 8px 40px;color: #6b6b6b;">No Workfows</h3>
                            <ul style="margin: 8px 0 30px 50px;color: #6b6b6b;">
                                <li>To manually assign Workflows to these balances, go to the <a style="font-size: 14px;" href="{{env('APP_CLIENT_URL').'/pages/ar-aging'}}">AR Aging</a>, search the Workflow column for "Needs workflow", and click the blue "Needs workflow" label to trigger a workflow.</li>
                                <li>To automatically assign Workflows, go to <a style="font-size: 14px;" href="{{env('APP_CLIENT_URL').'/pages/workflows-templates'}}">Workflow Templates</a> and update the automatic trigger rule, or create a new trigger rule so that workflows are triggered for these balances.</li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0 40px  35px 40px">
                            <h2 style="color: #131313; display: inline-block;border-bottom: 1px solid #cecece;padding-bottom: 5px;margin-bottom: 15px">AR per Incomplete Workfow</h2>
                            <h3 style="margin: 0 0 8px 40px;color: #6b6b6b;">How to read this chart</h3>
                            <ul style="margin: 8px 0 30px 50px;color: #6b6b6b;">
                                <li>This is the amount of AR dollars assigned to Workfows that <b style="font-size: 14px">are in progress</b> (i.e. incomplete).</li>
                                <li>It includes Workfows that are both <b style="font-size: 14px">ontime</b> (i.e. it's before all the Task's Due Dates) <b style="font-size: 14px">and overdue</b> (i.e. it's after one or more Task's Due Dates). As
                                    well as AR dollars for which there is no Workfow assigned (indicated by the bar labelled '-- Needs Workfow --').</li>
                            </ul>
                            <h3 style="margin: 0 0 8px 40px;color: #6b6b6b;">How to use this chart</h3>
                            <ul style="margin: 8px 0 30px 50px;color: #6b6b6b;">
                                <li>Use this chart to see the relative dollar-imporatance of diferent Workfows, so you know how to focus your operations and staf. </li>
                                <li>You can also see where your AR is bottlenecked, if some of the bars are much longer than others. </li>
                                <li>Hover over a Workfow to see the exact dollar amount.</li>
                                <li>Download the chart data to see the relative percentages (%) of each Workfow.</li>
                            </ul>
                            <p style="text-align: left">
                                <a style="font-size: 14px;" href="mailto:{{env('MAIL_FROM_ADDRESS')}}">Send feedback and suggestions</a>
                            </p>
                        </td>
                    </tr>
                    <tr style="background-color: #ecf0f6;">
                        <td style="padding: 30px 10px;">
                            <h3>Unsubscribe from these emails</h3>
                            <p style="font-size: 12px">
                                <b style="font-size: 12px">Login</b> to <a style="font-size: 12px" href="{{env('APP_CLIENT_URL').'/auth/login'}}" target="_blank">AR Proactive</a>, go to the <a style="font-size: 12px" href="{{env('APP_CLIENT_URL').'/pages/dashboard'}}" target="_blank">Dashboard</a>, and click <b style="font-size: 12px">"Email me this Dashboard"</b>. You'll be able to unsubscribe and change your preferences. Need help?
                                <a style="font-size: 12px" href="mailto:{{env('MAIL_FROM_ADDRESS')}}">Get support</a>.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        </tbody>
    </table>
    <!--[if mso]>
    </td>
    </tr>
    </table>
    </center>
    <![endif]-->
@endcomponent
