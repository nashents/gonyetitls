<div>
    <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th class="th-sm">{{ __('Rehandling#') }}
            </th>
            <th class="th-sm">{{ __('Start Time') }}
            </th>
            <th class="th-sm">{{ __('Open Hours(H)') }}
            </th>
            <th class="th-sm">{{ __('Open Mileage(Km)') }}
            </th>
            <th class="th-sm">{{ __('Work Description & Location') }}
            </th>
            <th class="th-sm">{{ __('Stop Time') }}
            </th>
            <th class="th-sm">{{ __('Close Hours(H)') }}
            </th>
            <th class="th-sm">{{ __('Close Mileage(Km)') }}
            </th>
          </tr>
        </thead>
        @if (isset($rehandlings))
        <tbody>
            @forelse ($rehandlings as $rehandling)
          <tr>
            <td>{{$rehandling->rehandling_number}}</td>
            <td>{{$rehandling->start_time}}</td>
            <td>{{$rehandling->open_hours}}</td>
            <td>{{$rehandling->open_mileage}}</td>
            <td>
                {{$rehandling->work ? $rehandling->work->description : ""}}
                @if ($rehandling->location)
                    @ {{$rehandling->location ? $rehandling->location->name : ""}}
                @endif
            </td>
              <td>{{$rehandling->stop_time}}</td>
              <td>{{$rehandling->close_hours}}</td>
              <td>{{$rehandling->close_mileage}}</td>
          </tr>
          @empty
          <tr>
            <td colspan="9">
                <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                    {{ __('No Rehandling Work Found ....') }}
                </div>
               
            </td>
          </tr>  
            @endforelse
        </tbody>
        @else
            <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
         @endif
      </table>
      <nav class="text-center" style="float: right">
        <ul class="pagination rounded-corners">
            @if (isset($rehandlings))
                {{ $rehandlings->links() }} 
            @endif 
        </ul>
    </nav>     
</div>


    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="rehandlingEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-60" role="document">
        <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Edit Rehandling Work') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="Update()" >
                <div class="modal-body">
                    <div class="row">
                         <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Start Time') }}</label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="start_time" placeholder="{{ __('Enter Start Time') }}"/>
                                @error('start_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                         <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Open Hours') }}</label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="open_hours" placeholder="{{ __('Enter Open Engine Hours') }}"/>
                                @error('open_hours') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                         <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Open Mileage') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="open_mileage" placeholder="{{ __('Enter Open Mileage') }}"/>
                                @error('open_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                         
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                              <div class="form-group">
                                <label for="name">{{ __('Work Descriptions') }}<span class="required" style="color: red">*</span></label>
                                <select class="form-control" wire:model.debounce.300ms="work_id" required>
                                    <option value="">{{ __('Select Work/Job') }}</option>
                                    @foreach ($works as $work)
                                        <option value="{{$work->id}}">{{$work->description}}</option>
                                    @endforeach
                                </select>
                                @error('work_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                <small><a href="{{ route('works.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Work') }}</a></small> <a href="#" wire:click.prevent="refresh('works')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                              <div class="form-group">
                                <label for="name">{{ __('Locations / Work Sites') }}</label>
                                <select class="form-control" wire:model.debounce.300ms="location_id">
                                    <option value="">{{ __('Select Site') }}</option>
                                    @foreach ($locations as $location)
                                        <option value="{{$location->id}}">{{$location->name}}</option>
                                    @endforeach
                                </select>
                                @error('location_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                <small><a href="{{ route('locations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Location / WorkSite') }}</a></small> <a href="#" wire:click.prevent="refresh('locations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </div>
               
                    <div class="row">
                         <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Close Time') }}</label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="close_time" placeholder="{{ __('Enter Close Time') }}"/>
                                @error('close_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                         <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Close Hours') }}</label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="close_hours" placeholder="{{ __('Enter Close Engine Hours') }}"/>
                                @error('close_hours') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                         <div class="col-md-4">
                            <div class="form-group">
                                <label for="name">{{ __('Close Mileage') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="close_mileage" placeholder="{{ __('Enter Close Mileage') }}"/>
                                @error('close_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                         
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Update') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>