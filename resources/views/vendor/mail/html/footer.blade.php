<tr class="{{isset($centeredFooter) && $centeredFooter === true ? 'footer-container' : ''}}">
    <td>
        <table class="footer {{isset($centeredFooter) && $centeredFooter === true  ? 'footer-centered' : ''}}" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
            <tr>
                <td class="content-cell text-left" align="center">
                    {{ Illuminate\Mail\Markdown::parse($slot) }}
                </td>
            </tr>
            <tr>
                <td style="padding-top: 25px;" class="text-red font-size-small">
                        AR PROACTIVE
                        <span class="border-left-transparent-10 border-right-transparent-10 font-size-small">|</span>
                        GET PAID
                </td>
            </tr>
            <tr>
                <td style="padding-top: 15px; font-size: 12px;">
                    <a class="link font-size-small" href="{{env('POWERED_BY')}}">{{env('POWERED_BY')}}</a>
                    <span class="border-left-transparent-10 border-right-transparent-10 font-size-small">|</span>
                    414.699.2541
                    <span class="border-left-transparent-10 border-right-transparent-10 font-size-small">|</span>
                    CHICAGO
                    <span class="border-left-transparent-10 border-right-transparent-10 font-size-small">|</span>
                    NEW YORK
                </td>
            </tr>
            <tr>
                <td style="padding-top: 15px; padding-bottom: 25px">
                    <img class="footer-logo" src="{{ URL::to('/') }}/img/ARProactiveLogo.png" alt="logo">
                </td>
            </tr>
        </table>
    </td>
</tr>
