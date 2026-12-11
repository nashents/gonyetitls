<div data-backdrop="static" data-keyboard="false" class="modal fade" id="tripDeleteModal{{$trip->id}}" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-danger">
            <div class="modal-body">
               <center>
                   <strong>{{ __('Are you sure you want to delete this Trip?') }}</strong>
                   @if($trip->is_invoiced || $trip->bills->count())
                       <br><small>{{ __('This trip has invoice(s)/bill(s) against it - deleting it will reverse their journal entries and payments too.') }}</small>
                   @endif
               </center>
            </div>
            <form action="{{route('trips.destroy', $trip->id)}}" method="POST" >
                {{ csrf_field() }}
                <input type="hidden" name="_method" value="DELETE">
            <div class="modal-footer no-border">
                <div class="btn-group" role="group">
                    <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                    <button onClick="this.form.submit(); this.disabled=true; this.value='Sending…'; " class="btn bg-black btn-wide btn-rounded" ><i class="fa fa-trash"></i>{{ __('Delete') }}</button>
                </div>
                <!-- /.btn-group -->
            </div>
        </form>
        </div>
    </div>
</div>