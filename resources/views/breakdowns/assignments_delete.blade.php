<div data-backdrop="static" data-keyboard="false" class="modal fade" id="breakdown_assignmentDeleteModal{{ $breakdown_assignment->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-danger">
            <div class="modal-body">
               <center> <strong>{{ __('Are you sure you want to delete this Breakdown Assignment?') }}</strong> </center> 
            </div>
            <form action="{{route('breakdown_assignments.destroy', $breakdown_assignment->id)}}" method="POST" >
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