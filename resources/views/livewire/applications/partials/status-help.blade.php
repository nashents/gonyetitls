<div style="margin-top:12px; padding:10px 12px; background:#f7f7f9; border:1px solid #e5e5e5; border-radius:4px; font-size:13px; font-style:normal; line-height:1.5;">
    <div style="font-weight:600; margin-bottom:6px;"><i class="fa fa-info-circle"></i> {{ __('What each status means') }}</div>
    <div style="margin-bottom:6px;" class="text-muted">Contracted or Hired follows the post's contract type, so only the matching one is offered.</div>
    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td style="width:95px; vertical-align:top; padding:3px 8px 3px 0;"><span class="badge bg-primary">{{ __('Applied') }}</span></td>
            <td style="vertical-align:top; padding:3px 0;">{{ __('Application captured, still being screened.') }}</td>
        </tr>
        <tr>
            <td style="vertical-align:top; padding:3px 8px 3px 0;"><span class="badge bg-info">{{ __('Engaged') }}</span></td>
            <td style="vertical-align:top; padding:3px 0;">{{ __('Passed the interviews and management decided to engage. Offer stage, no staff record yet.') }}</td>
        </tr>
        <tr>
            <td style="vertical-align:top; padding:3px 8px 3px 0;"><span class="badge bg-danger">{{ __('Declined') }}</span></td>
            <td style="vertical-align:top; padding:3px 0;">{{ __('Failed or turned down at any step.') }}</td>
        </tr>
        <tr>
            <td style="vertical-align:top; padding:3px 8px 3px 0;"><span class="badge bg-warning">{{ __('Contracted') }}</span></td>
            <td style="vertical-align:top; padding:3px 0;">{{ __('Joined on a') }} <strong>{{ __('Fixed Term') }}</strong> {{ __('post. Employee (or Driver) record and login created automatically, with the contract end date from the post duration.') }}</td>
        </tr>
        <tr>
            <td style="vertical-align:top; padding:3px 8px 3px 0;"><span class="badge bg-success">{{ __('Hired') }}</span></td>
            <td style="vertical-align:top; padding:3px 0;">{{ __('Joined on a') }} <strong>{{ __('Full Time') }}</strong> {{ __('(permanent) post. Employee (or Driver) record and login created automatically.') }}</td>
        </tr>
    </table>
</div>
