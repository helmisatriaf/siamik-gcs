<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Relationship;
use App\Models\Student;
use App\Models\Student_relationship;
use App\Models\Brothers_or_sister;
use App\Models\Roles;

use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentController extends Controller
{
   public function index(Request $request){

      try {
         //code...

         session()->flash('page',  $page = (object)[
            'page' => 'students',
            'child' => 'database students',
         ]);
         

         $grades = Grade::orderBy('id', 'asc')->get();

         $form = (object) [
            'sort' => $request->sort? $request->sort : null,
            'order' => $request->order? $request->order : null,
            'status' => $request->status? $request->status : null,
            'search' => $request->search? $request->search : null,
            'type' => $request->type? $request->type : null,
            'grade_id' => $request->grade_id && $request->grade_id !== 'all'? $request->grade_id : null,
         ];

         $data = [];
         $order = $request->sort ? $request->sort : 'desc';
         
         $status = $request->status? ($request->status == 'active' ? true : false) : true;
         $is_graduate = $request->status && $request->status == 'graduate' ? true : false;
         
         if($request->search || ($request->grade_id && $request->order && $order && $request->status && $request->type && $request->grade_id)){
            
            $dataModel = new Student();
            
            $data = $dataModel->with('grade')
            ->where('is_active', $status);
            
            if($form->search){

               $data = $data->where($request->type,'LIKE','%'. $request->search .'%');
            }
            
            if($form->grade_id){

               $data = $data->where('grade_id', $form->grade_id) ->orderBy('name', 'asc');
            }

            if($form->order && $order) {
               
               $data = $data->orderBy($request->order, $order);
               
            }

            $data = $data->paginate(35);


         } else {
            $data = Student::with('grade')
            ->where('is_active', true)
            ->orderBy('grade_id', 'asc')
            ->orderBy('name', 'asc')
            ->paginate(15);
         }

         
         return view('components.student.tableStudent')->with('data', $data)->with('form', $form)->with('grades', $grades);
      } catch (Exception $err) {
         dd($err);
         return abort(500, 'Internal server error');
      }
   }



   public function detail($id){
      try {
         // session()->flash('preloader', true);
         session()->flash('page',  $page = (object)[
            'page' => 'students',
            'child' => 'database students',
         ]);

         //code...

         if(session('role') == 'parent')
         {
            $idRelationship = Relationship::where('user_id', $id)->value('id');

            $student = Student::join('student_relationships', 'students.id', '=', 'student_relationships.student_id')
               ->join('users', 'users.id', '=', 'students.user_id')
               ->where('student_relationships.relationship_id', $idRelationship) 
               ->select('students.*', 'students.name as student_name', 'users.*')
               ->first();

            // dd($student);

            $roleName = Roles::find($student->user->role_id)->name;
            $brotherOrSister = Student::find($student->id);
            
            if($brotherOrSister != null){
               $data = (object) [
                  'student' => $student,
                  'brother_or_sisters' => $brotherOrSister->brotherOrSister()->get(),
                  'after_create' => false,
                  'roleName' => $roleName,
               ];
            } else {
               $data = (object) [
                  'student' => $student,
                  'brother_or_sisters' => [],
                  'after_create' => false,
                  'roleName' => $roleName,
               ];
            }

            
            // dd($data);
         } 
         else 
         {
            $student = Student::with(['grade', 'user', 'relationship.user'])->where('unique_id', $id)->first();
         
            if(!DB::table('students')->where('unique_id', $id)->first())
            {
               return abort(404);
            }
   
            if($student->user != null){
               $roleName = Roles::find($student->user->role_id)->name;
            }
            else{
               $roleName = "";
            }

            // $brotherOrSister = Student::find($student->id);
            // dd($student);
            $data = (object) [

               'student' => $student,
               // 'brother_or_sisters' => $brotherOrSister->brotherOrSister()->get(),
               'after_create' => false,
               'roleName' => $roleName,
            ];
         }
         
         return view('components.student.detailStudent')->with('data', $data);

         
      } catch (Exception $err) {
         
         dd($err);
         // return abort(500);
      }
   }

   public function edit($id)
   {
      try {
         // session()->flash('preloader', true);
         session()->flash('page',  $page = (object)[
            'page' => 'students',
            'child' => 'database students',
         ]);
         
         $student = Student::with(['relationship','grade'])->where('unique_id', $id)->first();
         // $brotherOrSister = Student::find($student->id);
         $allGrade = Grade::orderBy('id', 'asc')->get();
        
         // dd($student->relationship);
         $data = (object) [
            'student' => $student,
            // 'brother_or_sisters' => $brotherOrSister->brotherOrSister()->get(),
            'allGrade' => $allGrade,
         ];
         
         return view('components.student.editStudent')->with('data', $data);
      } catch (Exception $err) {
         return dd($err);
      }
   }

   public function actionEdit(Request $request, $id)
   {

      DB::beginTransaction();

      Log::info('StudentController@actionEdit: Request Data: ' . json_encode($request->all()) . ', Student ID: ' . $id);

      // dd($request);

      // session()->flash('preloader', true);
      session()->flash('page',  $page = (object)[
         'page' => 'students',
         'child' => 'database students',
      ]);


      try {
         $date_format = new RegisterController();   
         $student_unique_id = Student::where('id', $id)->update([
            'nisn' => $request->nisn,
         ]);
         $student_unique_id = Student::where('id', $id)->value('unique_id');

         // dd($student_unique_id);
         $credentials = [
            'id' => $id,
            'name' => $request->studentName,
            'grade_id' => $request->gradeId,
            'gender' => $request->studentGender,
            'religion' => $request->studentReligion,
            'nisn' => $request->nisn,
            'place_birth' => $request->studentPlace_birth,
            'date_birth' => $request->studentDate_birth ? $date_format->changeDateFormat($request->studentDate_birth) : null,
            'id_or_passport' => $request->studentId_or_passport,
            'nationality' => $request->studentNationality,
            'place_of_issue' => $request->studentPlace_of_issue,
            'date_exp' => $request->studentDate_exp ? $date_format->changeDateFormat($request->studentDate_exp) : null,
            'date_of_registration' => $request->date_of_registration ? $date_format->changeDateFormat($request->date_of_registration) : null,
            // 'created_at' => $request->created_at ? date('Y-m-d H:i:s', strtotime($this->changeDateFormat($request->created_at))) : null,
         ];
         
         $rules = [
            'name' => $request->studentName,
            'grade_id' => $request->gradeId,
            'gender' => $request->studentGender,
            'religion' => $request->studentReligion,
            'nisn' => $request->nisn,
            'place_birth' => $request->studentPlace_birth,
            'date_birth' => $request->studentDate_birth ? $date_format->changeDateFormat($request->studentDate_birth) : null,
            'id_or_passport' => $request->studentId_or_passport,
            'nationality' => $request->studentNationality,
            'place_of_issue' => $request->studentPlace_of_issue,
            'date_exp' => $request->studentDate_exp !== '' ? $date_format->changeDateFormat($request->studentDate_exp) : null,
            'date_of_registration' => $request->date_of_registration ? $date_format->changeDateFormat($request->date_of_registration) : null,
            // 'created_at' => $request->created_at ? date('Y-m-d H:i:s', strtotime($this->changeDateFormat($request->created_at))) : null,
            // Father rules
            'father_relation' => 'father',
            'father_name' => $request->fatherName,
            'father_religion' => $request->fatherReligion,
            'father_place_birth' => $request->fatherPlace_birth,
            'father_date_birth' => $request->fatherBirth_date ? $date_format->changeDateFormat($request->fatherBirth_date) : null,
            'father_id_or_passport' => $request->fatherId_or_passport,
            'father_nationality' => $request->fatherNationality,
            'father_occupation' => $request->fatherOccupation,
            'father_company_name' => $request->fatherCompany_name,
            'father_company_address' => $request->fatherCompany_address,
            'father_phone' => $request->fatherCompany_phone,
            'father_home_address' => $request->fatherHome_address,
            'father_telephone' => $request->fatherTelephhone,
            'father_mobilephone' => $request->fatherMobilephone,
            'father_email' => $request->fatherEmail,
            // Mother rules
            'mother_relation' => 'mother',
            'mother_name' => $request->motherName,
            'mother_religion' => $request->motherReligion,
            'mother_place_birth' => $request->motherPlace_birth,
            'mother_date_birth' => $request->motherBirth_date ? $date_format->changeDateFormat($request->motherBirth_date) : null,
            'mother_id_or_passport' => $request->motherId_or_passport,
            'mother_nationality' => $request->motherNationality,
            'mother_occupation' => $request->motherOccupation,
            'mother_company_name' => $request->motherCompany_name,
            'mother_company_address' => $request->motherCompany_address,
            'mother_phone' => $request->motherCompany_phone,
            'mother_home_address' => $request->motherHome_address,
            'mother_telephone' => $request->motherTelephhone,
            'mother_mobilephone' => $request->motherMobilephone,
            'mother_email' => $request->motherEmail,

            //brother and sister

            // 'brotherOrSisterName1' => $request->brotherOrSisterName1, 
            // 'brotherOrSisterBirth_date1' => $request->brotherOrSisterBirth_date1? $date_format->changeDateFormat($request->brotherOrSisterBirth_date1) : null,
            // 'brotherOrSisterGrade1' => $request->brotherOrSisterGrade1,
            // 'brotherOrSisterName2' => $request->brotherOrSisterName2, 
            // 'brotherOrSisterBirth_date2' => $request->brotherOrSisterBirth_date2? $date_format->changeDateFormat($request->brotherOrSisterBirth_date2) : null,
            // 'brotherOrSisterGrade2' => $request->brotherOrSisterGrade2,
            // 'brotherOrSisterName3' => $request->brotherOrSisterName3, 
            // 'brotherOrSisterBirth_date3' => $request->brotherOrSisterBirth_date3? $date_format->changeDateFormat($request->brotherOrSisterBirth_date3) : null,
            // 'brotherOrSisterGrade3' => $request->brotherOrSisterGrade3,
            // 'brotherOrSisterName4' => $request->brotherOrSisterName4, 
            // 'brotherOrSisterBirth_date4' => $request->brotherOrSisterBirth_date4? $date_format->changeDateFormat($request->brotherOrSisterBirth_date4) : null,
            // 'brotherOrSisterGrade4' => $request->brotherOrSisterGrade4,
            // 'brotherOrSisterName5' => $request->brotherOrSisterName5, 
            // 'brotherOrSisterBirth_date5' => $request->brotherOrSisterBirth_date5? $date_format->changeDateFormat($request->brotherOrSisterBirth_date5) : null,
            // 'brotherOrSisterGrade5' => $request->brotherOrSisterGrade5,
         ];     
         
         $validator = Validator::make($rules, [
            'name' => 'string|required|min:3',
            'grade_id' => 'integer|required',
            'gender' => 'string|required',
            'religion' => 'string|required',
            'place_birth' => 'string|required',
            'date_birth' => 'date|required',
            'id_or_passport' => 'string|required|min:15|max:16',
            'nationality' => 'string|required|min:3',
            'place_of_issue' => 'nullable|string',
            'date_exp' => 'nullable|date',
            'date_of_registration' => 'nullable|date',
            // father validation 
            'father_name' => 'string|required|min:3',
            'father_religion' => 'string|required',
            'father_place_birth' => 'string|required',
            'father_date_birth' => 'date|required',
            'father_id_or_passport' => 'string|required|min:15|max:16',
            'father_nationality' => 'string|required',
            'father_phone' => 'nullable|string|max:13',
            'father_home_address' => 'required|string',
            'father_mobilephone' => 'required|string|max:13|min:9',
            'father_telephone' => 'nullable|string|max:13',
            'father_email' => 'required|string|email',
            //mother validation
            'mother_name' => 'string|required|min:3',
            'mother_religion' => 'string|required',
            'mother_place_birth' => 'string|required',
            'mother_date_birth' => 'date|required',
            'mother_id_or_passport' => 'string|required|min:15|max:16',
            'mother_nationality' => 'string|required',
            'mother_occupation' => 'nullable|string',
            'mother_company_name' => 'nullable|string',
            'mother_company_address' => 'nullable|string',
            'mother_phone' => 'nullable|string|max:13',
            'mother_home_address' => 'required|string',
            'mother_telephone' => 'nullable|string|max:13',
            'mother_mobilephone' => 'required|string|max:13|min:9',
            'mother_email' => 'required|string|email',
         ]);       
         
         if($validator->fails()){
            return redirect('/superadmin/update/' . $student_unique_id)->withErrors($validator->messages())->withInput($rules);
         }

         // CHANGE MOTHER AND FATHER NAME TO RELATIONSHIP
         $relationship = Student_relationship::where('student_id', $id)->get();

         // dd($relationship);
   
         if($relationship->isEmpty()){
            Log::info('StudentController@handleRelationship: Request Data: tidak ada relationship, Student ID: ' . $id);
            $student = Student::where('id', $id)->first();
            $relationship = $this->handleRelationship($request, $student);
         }elseif (count($relationship) == 1){
            $student = Student::where('id', $id)->first();
            $relationship = $this->handleRelationship($request, $student);
         }else{
            Log::info('StudentController@handleRelationship: ada relationship');
            foreach($relationship as $rel){
               $relationship = Relationship::where('id', $rel->relation_id)->value('relation');
               if($relationship == 'father'){
                  Relationship::where('id', $rel->relation_id)->update([
                     'name' => $request->fatherName,
                  ]);
               }
               elseif($relationship == 'mother'){
                  Relationship::where('id', $rel->relation_id)->update([
                     'name' => $request->motherName,
                  ]);
               }
            }
         }

         Student::where('id', $id)->update($credentials);
         DB::commit();

         session()->flash('after_update_student');

         $student = Student::with(['relationship','grade'])->where('id', $id)->first();
         // $brotherOrSister = Student::find($student->id);
         $allGrade = Grade::orderBy('id', 'asc')->get();
        
         // dd($student->relationship);
         $data = (object) [
            'student' => $student,
            // 'brother_or_sisters' => $brotherOrSister->brotherOrSister()->get(),
            'allGrade' => $allGrade,
         ];
         
         return view('components.student.editStudent')->with('data', $data);
         
         // return redirect()->back();
         // return view('components.student.detailStudent')->with('data', $data);
         
      } catch (Exception $err) {
         dd($err);
         DB::rollBack();
         return abort(500, 'Internal server error !!!');
      }
   }

   private function handleRelationship($request, $student)
   {
      try {
         $credentialsFather = [
            'relation' => 'father',
            'user_id' => null,
            'name' => $request->fatherName,
            'religion' => $request->fatherReligion,
            'place_birth' => $request->fatherPlace_birth,
            'date_birth' => $request->fatherBirth_date ? $this->changeDateFormat($request->fatherBirth_date) : null,
            'id_or_passport' => $request->fatherId_or_passport,
            'nationality' => $request->fatherNationality,
            'occupation' => $request->fatherOccupation,
            'company_name' => $request->fatherCompany_name,
            'company_address' => $request->fatherCompany_address,
            'phone' => $request->fatherCompany_phone,
            'home_address' => $request->fatherHome_address,
            'telephone' => $request->fatherTelephhone,
            'mobilephone' => $request->fatherMobilephone,
            'email' => $request->fatherEmail,
         ];

         $credentialsMother = [
            'relation' => 'mother',
            'user_id' => null,
            'name' => $request->motherName,
            'religion' => $request->motherReligion,
            'place_birth' => $request->motherPlace_birth,
            'date_birth' => $request->motherBirth_date ? $this->changeDateFormat($request->motherBirth_date) : null,
            'id_or_passport' => $request->motherId_or_passport,
            'nationality' => $request->motherNationality,
            'occupation' => $request->motherOccupation,
            'company_name' => $request->motherCompany_name,
            'company_address' => $request->motherCompany_address,
            'phone' => $request->motherCompany_phone,
            'home_address' => $request->motherHome_address,
            'telephone' => $request->motherTelephhone,
            'mobilephone' => $request->motherMobilephone,
            'email' => $request->motherEmail,
         ];

         $checkIdFather = Relationship::where('id_or_passport', $credentialsFather['id_or_passport'])->first();
         $checkIdMother = Relationship::where('id_or_passport', $credentialsMother['id_or_passport'])->first();

         // dd($checkIdFather, $checkIdMother);

         $father = $checkIdFather && $checkIdFather->relation == 'father'? $this->updateRelation($checkIdFather->id, $credentialsFather) : Relationship::create($credentialsFather);
         $mother = $checkIdMother && $checkIdMother->relation == 'mother'? $this->updateRelation($checkIdMother->id, $credentialsMother) : Relationship::create($credentialsMother);

         Student_relationship::create(['student_id' => $student->id,'relation_id' => $father->id]);
         Student_relationship::create(['student_id' => $student->id,'relation_id' => $mother->id]);

         Log::info('StudentController@handleRelationship: Student ID: ' . $student->id . ', Father ID: ' . $father->id . ', Mother ID: ' . $mother->id);

         return (object)['success' => true, 'dataRelation' => (object)['father' => $father, 'mother' => $mother]];

      } catch (\Exception $e) {
        dd($e->getMessage());
      }
   }

   // private function handleRelationship($request, $id)
   // {
   //    try {
   //       $date_format = new RegisterController();
   //       $credentialFather = [
   //          'relation' => 'father',
   //          'name' => $request->fatherName,
   //          'religion' => $request->fatherReligion,
   //          'place_birth' => $request->fatherPlace_birth,
   //          'date_birth' => $request->fatherBirth_date ? $date_format->changeDateFormat($request->fatherBirth_date) : null,
   //          'id_or_passport' => $request->fatherId_or_passport,
   //          'nationality' => $request->fatherNationality,
   //          'occupation' => $request->fatherOccupation,
   //          'company_name' => $request->fatherCompany_name,
   //          'company_address' => $request->fatherCompany_address,
   //          'phone' => $request->fatherCompany_phone,
   //          'home_address' => $request->fatherHome_address,
   //          'telephone' => $request->fatherTelephhone,
   //          'mobilephone' => $request->fatherMobilephone,
   //          'email' => $request->fatherEmail,
   //       ];

   //       $credentialMother = [
   //          'relation' => 'mother',
   //          'name' => $request->motherName,
   //          'religion' => $request->motherReligion,
   //          'place_birth' => $request->motherPlace_birth,
   //          'date_birth' => $request->motherBirth_date ? $date_format->changeDateFormat($request->motherBirth_date) : null,
   //          'id_or_passport' => $request->motherId_or_passport,
   //          'nationality' => $request->motherNationality,
   //          'occupation' => $request->motherOccupation,
   //          'company_name' => $request->motherCompany_name,
   //          'company_address' => $request->motherCompany_address,
   //          'phone' => $request->motherCompany_phone,
   //          'home_address' => $request->motherHome_address,
   //          'telephone' => $request->motherTelephhone,
   //          'mobilephone' => $request->motherMobilephone,
   //          'email' => $request->motherEmail,
   //       ];
         
   //       $student = Student::with('relationship')->where('id', $id)->first();

   //       foreach($student->relationship as $value)
   //       {
   //          if($value->relation == 'father')
   //          {
   //             Relationship::where('id', $value->id)->update($credentialFather);
   //          } else {
   //             Relationship::where('id', $value->id)->update($credentialMother);
   //          }
   //       }
         
   //       return (object)[
   //          'status' => true,
   //          'father' => $credentialFather,
   //          'mother' => $credentialMother,
   //       ];

   //    } catch (Exception $err) {
         
   //       DB::rollBack();
         
   //       return (object)[
   //          'status' => false,
   //          'error' => $err,
   //       ];
   //    }
   // }

   private function handleBrotherOrSister($credentials, $id)
   {
      try {

         // dd($credentials);
         Brothers_or_sister::where('student_id', $id)->delete();

         $credentialsBrotherOrSister = [];
         
         if($credentials['brotherOrSisterName1'] && $credentials['brotherOrSisterBirth_date1'] && $credentials['brotherOrSisterGrade1'] !== null) 
         {
            array_push($credentialsBrotherOrSister, (array)['name' => $credentials['brotherOrSisterName1'], 'date_birth' => $this->changeDateFormat($credentials['brotherOrSisterBirth_date1']), 'grade' => $credentials['brotherOrSisterGrade1'], 'student_id' => $id]);
         }
         if($credentials['brotherOrSisterName2'] && $credentials['brotherOrSisterBirth_date2'] && $credentials['brotherOrSisterGrade2'] !== null)
         {
            array_push($credentialsBrotherOrSister, (array)['name' => $credentials['brotherOrSisterName2'], 'date_birth' => $this->changeDateFormat($credentials['brotherOrSisterBirth_date2']), 'grade' => $credentials['brotherOrSisterGrade2'], 'student_id' => $id]);
         }
         if($credentials['brotherOrSisterName3'] && $credentials['brotherOrSisterBirth_date3'] && $credentials['brotherOrSisterGrade3'] !== null)
         {
            array_push($credentialsBrotherOrSister, (array)['name' => $credentials['brotherOrSisterName3'], 'date_birth' => $this->changeDateFormat($credentials['brotherOrSisterBirth_date3']), 'grade' => $credentials['brotherOrSisterGrade3'], 'student_id' => $id]);
         }
         if($credentials['brotherOrSisterName4'] && $credentials['brotherOrSisterBirth_date4'] && $credentials['brotherOrSisterGrade4'] !== null)
         {
            array_push($credentialsBrotherOrSister, (array)['name' => $credentials['brotherOrSisterName4'], 'date_birth' => $this->changeDateFormat($credentials['brotherOrSisterBirth_date4']), 'grade' => $credentials['brotherOrSisterGrade4'], 'student_id' => $id]);
         }
         if($credentials['brotherOrSisterName5'] && $credentials['brotherOrSisterBirth_date5'] && $credentials['brotherOrSisterGrade5'] !== null)
         {
            array_push($credentialsBrotherOrSister, (array)['name' => $credentials['brotherOrSisterName5'], 'date_birth' => $this->changeDateFormat($credentials['brotherOrSisterBirth_date5']), 'grade' => $credentials['brotherOrSisterGrade5'], 'student_id' => $id]);
         }

         // dd($credentialsBrotherOrSister);

         Brothers_or_sister::insert($credentialsBrotherOrSister);

         return (object)[
            'status' => true,
            'data' => $credentialsBrotherOrSister,
         ];
      } catch (Exception $err) {

         DB::rollBack();
         return (object)[
            'status' => false,
            'error' => $err,
         ];
      }
   }

   private function changeDateFormat($date)
   {
      // dd($date);
      return \Carbon\Carbon::parse($date)->format('Y-m-d');
      // return \Carbon\Carbon::createFromFormat('Y-m-d', $date)->format('Y-m-d'); // Change the format according to your needs
   }
                 
   private function updateRelation($id, $credential)
   {

      
      try {
         //code...
         
         Relationship::where('id', $id)->update($credential);

         return Relationship::where('id', $id)->first();

      } catch (Exception $err) {
         return dd($err);
      }
   }

   public function export(Request $request)
   {
      $filename = 'Data Siswa Great Crystal School Preschool - Secondary Tahun Ajaran ' . session('academic_year') . '.csv';

      $headers = [
         'Content-Type'        => 'text/csv; charset=UTF-8',
         'Content-Disposition' => 'attachment; filename="' . $filename . '"',
         'Cache-Control'       => 'no-store, no-cache',
      ];

      $callback = function () {
         $out = fopen('php://output', 'w');

         // BOM supaya Excel membaca UTF-8 dengan benar
         fwrite($out, "\xEF\xBB\xBF");
         // Paksa Excel memakai titik koma sebagai pemisah kolom
         fwrite($out, "sep=;\n");

         fputcsv($out, [
            'No', 'ID Unik', 'Nama', 'Kelas', 'Jenis Kelamin', 'Agama', 'NISN',
            'Tempat Lahir', 'Tanggal Lahir', 'ID / Paspor', 'Kewarganegaraan',
            'Tanggal Registrasi', 'Tempat Penerbitan', 'Tanggal Kadaluarsa', 'Status',
         ], ';');

         $no = 0;

         Student::with('grade')
            ->where('is_active', 1)                 // hanya siswa aktif
            ->orderBy('grade_id', 'asc')
            ->orderBy('name', 'asc')
            ->chunk(500, function ($students) use ($out, &$no) {
               foreach ($students as $s) {
                  fputcsv($out, [
                     ++$no,
                     $s->unique_id,
                     $s->name,
                     $s->grade?->name . '-' . $s->grade?->class,
                     $s->gender,
                     $s->religion,
                     $s->nisn ? '="' . $s->nisn . '"' : '',
                     $s->place_birth,
                     $s->date_birth,
                     $s->id_or_passport ? '="' . $s->id_or_passport . '"' : '',
                     $s->nationality,
                     $s->date_of_registration,
                     $s->place_of_issue,
                     $s->date_exp,
                     'Aktif',
                  ], ';');
               }
            });

         fclose($out);
      };

      return new StreamedResponse($callback, 200, $headers);
   }
}