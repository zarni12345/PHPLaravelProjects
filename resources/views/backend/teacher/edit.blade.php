@extends('backend.layouts.app')
@section('content')              
                                   
                
                <!-- START BREADCRUMB -->
                <ul class="breadcrumb">
                    <li><a href="#">Home</a></li>
                    <li class="active">Teacher</li>
                </ul>
                <!-- END BREADCRUMB -->
                
                <!-- PAGE TITLE -->
                <div class="page-title">                    
                    <h2><span class="fa fa-arrow-circle-o-left"></span> Edit Teacher</h2>
                </div>
                <!-- END PAGE TITLE -->                
                
                <!-- PAGE CONTENT WRAPPER -->
                <div class="page-content-wrap">
                
                    <div class="row">
                        <div class="col-md-12">
                            
                            <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                                {{ csrf_field() }}
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Edit Teacher</h3>
                                   
                                </div>
                                
                                <div class="panel-body">                                                                        
                                    
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">First Name <span class="required">*</span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                                <input type="text" name="first_name" value="{{ old('name',$getRecord->name) }}" required class="form-control"/>
                                            </div>                                            
                                            <div class="required">{{ $errors->first('first_name') }}</div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Last Name <span class="required">*</span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                                <input type="text" name="last_name" value="{{ old('last_name',$getRecord->last_name) }}" required class="form-control"/>
                                            </div>                                            
                                            <div class="required">{{ $errors->first('last_name') }}</div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Gender<span class="required">*</span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                           <select class="form-control" required name="gender">
                                           <option {{ ($getRecord->gender=='Male')?'selected':'' }} value="Male">Male</option>
                                            <option {{ ($getRecord->gender=='Female')?'selected':'' }} value="Female">Female</option>
                                          
                                           </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Date of Birth <span class="required">*</span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                                <input type="date" name="date_of_birth" value="{{ old('date_of_birth',$getRecord->date_of_birth) }}" required class="form-control"/>
                                            </div>                                            
                                            <div class="required">{{ $errors->first('date_of_birth') }}</div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Date of Joining <span class="required">*</span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                                <input type="date" name="date_of_joining" value="{{ old('date_of_joining',$getRecord->date_of_joining) }}" required class="form-control"/>
                                            </div>                                            
                                            <div class="required">{{ $errors->first('date_of_joining') }}</div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Mobile Number <span class="required">*</span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                                <input type="text" name="mobile_number" value="{{ old('mobile_number', $getRecord->mobile_number) }}" required class="form-control"/>
                                            </div>                                            
                                            <div class="required">{{ $errors->first('mobile_number') }}</div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Marital Status<span class="required">*</span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                           <select class="form-control" required name="marital_status">
                                           <option {{ ($getRecord->marital_status=='Single')?'selected':'' }} value="Single">Single</option>
                                            <option {{ ($getRecord->marital_status=='Married')?'selected':'' }} value="Married">Married</option>
                                          
                                           </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Profile Pic</label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <input style="padding:5px;" type="file" name="profile_pic" class="form-control"/>
                                            @if(!empty($getRecord->getProfile()))
                                                <img style="width: 50px; height:50px; border-radius: 50%;" src="{{ $getRecord->getProfile() }}">
                                            @endif                                        
                                        </div>
                                        
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Current Address <span class="required">*</span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            
                                                <textarea name="address" required class="form-control">{{ old('address',$getRecord->address) }}</textarea>
                                                                                    
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Permanent Address <span class="required">*</span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            
                                                <textarea name="permanent_address" required class="form-control">{{ old('permanent_address', $getRecord->permanent_address) }}</textarea>
                                                                                    
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Qualification <span class="required"></span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            
                                                <textarea name="qualification"  class="form-control">{{ old('qualification', $getRecord->qualification) }}</textarea>
                                                                                    
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Work Experience <span class="required"></span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            
                                                <textarea name="work_experience"  class="form-control">{{ old('work_experience', $getRecord->work_experience) }}</textarea>
                                                                                    
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Note <span class="required"></span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            
                                                <textarea name="note"  class="form-control">{{ old('note',$getRecord->note) }}</textarea>
                                                                                    
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Email <span class="required">*</span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                                <input type="text" name="email" value="{{ old('email',$getRecord->email) }}" required class="form-control"/>
                                            </div>  
                                            <div class="required">{{ $errors->first('email') }}</div>                                          
                                      
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">                                        
                                        <label class="col-md-3 col-xs-12 control-label">Password <span class="required"></span></label>
                                        <div class="col-md-6 col-xs-12">
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-unlock-alt"></span></span>
                                                <input type="password" name="password" class="form-control"/>
                                                
                                            </div>            
                                            (Do you want to change password so please enter otherwise leave it blank?)
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Status <span class="required">*</span></label>
                                        <div class="col-md-6 col-xs-12">                                            
                                           <select class="form-control" required name="status">
                                               <option {{ ($getRecord->status==1)?'selected':'' }} value="1">Active</option>
                                               <option {{ ($getRecord->status==0)?'selected':'' }} value="0">Inactive</option>
                                           </select>
                                        </div>
                                    </div>

                                </div>
                                <div class="panel-footer">
                                                                       
                                    <button class="btn btn-primary pull-right">Submit</button>
                                </div>
                            </div>
                            </form>
                            
                        </div>
                    </div>                    
                    
                </div>
                
                    


                  
                    
                <!-- END PAGE CONTENT WRAPPER -->                                    
                </div> 
@endsection

@section('script')
 
@endsection               