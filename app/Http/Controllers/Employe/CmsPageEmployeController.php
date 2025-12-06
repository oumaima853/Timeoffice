<?php

namespace App\Http\Controllers\Employe;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;


class CmsPageEmployeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Session::put('active_page', 'cms_pages');

        $CmsPages = CmsPage::get()->toArray();
        //dd($CmsPage);
        //array pour cmspages.blade.php !!
        return view('employe.pages.cms_pages_employe')->with(compact('CmsPages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(CmsPage $cmsPage)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request , $id=null)
    {
        Session::put('active_page', 'cms_pages');
        //tester si id existe alors edit sinon create!!
        if($id==""){
            $title = "Add CMS Page Employe";
            $cmspage = new CmsPage;
            $message ="Cms Page Employe Added Successfully";
        }else{
            $title ="Edit CMS Page Employe";
            $cmspage =CmsPage::find($id);
            $message ="Cms Page Employe updated Successfully";
        }


         if($request->isMethod('post')){
            $data = $request->all();
           // echo "<pre>"; print_r($data); die;

           $rules = [
            'title' => 'required',
            'url' => 'required',
            'description' => 'required',

        ];
        
        $customMessages = [
            'title.required' => 'title est obligatoire.',
            'url.required' => 'url est obligatoire.',
            'description.required' => 'description est obligatoire.',
        ];
        
        $this->validate($request, $rules, $customMessages);

        $cmspage->title =$data['title'];
        $cmspage->url =$data['url'];
        $cmspage->description =$data['description'];
        $cmspage->meta_title =$data['meta_title'];
        $cmspage->meta_description =$data['meta_description'];
        $cmspage->meta_keywords =$data['meta_keywords'];
        $cmspage->status = 1;
        $cmspage->save();
        return redirect('employe/cms-pages-employe')->with('success_message',$message);


         }
        // c a d qu'on peut utiliser la variable $title dans la page add-edit-cms-page
        return view('employe.pages.add-edit-cms-page-employe')->with(compact('title','cmspage'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        if ($request->ajax()) {
        
        
            $data = $request->all();
            //echo "<pre>"; print_r($data); die;
            if($data['status']=='Active'){
                $status =0;
            }else{
                $status = 1;
            }
            CmsPage::where('id',$data['page_id'])->update([ 'status'=> $status]);
            return response()->json(['status'=> $status , 'page_id'=> $data['page_id']]);
            
        }



    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        CmsPage::where('id',$id)->delete();
        return redirect()->back()->with('success_message','CMD Page Employe deleted successfully');
    }
}
