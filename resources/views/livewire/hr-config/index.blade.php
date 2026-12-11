<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5><i class="fa fa-cog"></i> {{ __('Human Resources Config') }}</h5>
                            </div>
                        </div>
                        <div class="panel-body p-20">
                            <form wire:submit.prevent="save()">
                                <h5 class="underline mt-0">{{ __('Recruitment') }}</h5>
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="recruitment_pass_score">{{ __('Interview Pass Score Average (%)') }}<span class="required" style="color: red">*</span></label>
                                            <div class="input-group">
                                                <input type="number" step="0.01" min="0" max="100" id="recruitment_pass_score" class="form-control" wire:model.defer="recruitment_pass_score" required>
                                                <span class="input-group-addon">%</span>
                                            </div>
                                            @error('recruitment_pass_score') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <p class="text-muted" style="padding-top:25px;">
                                            On Applications, a candidate's interview scores are averaged. The Management Decision stays locked until that average reaches this pass score.
                                        </p>
                                    </div>
                                </div>
                                <div class="btn-group" role="group">
                                    <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i> {{ __('Save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
