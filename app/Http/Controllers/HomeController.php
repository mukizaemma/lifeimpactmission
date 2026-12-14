<?php

namespace App\Http\Controllers;
use App\Models\News;

use App\Models\Team;
// use Google\Recaptcha\Recaptcha;
use App\Http\Controllers\Concerns\StoresOptimizedImages;
use App\Models\About;
use App\Models\Event;
use App\Models\Image;
use App\Models\Slide;
use App\Models\Donate;
use App\Models\Impact;
use App\Models\Mother;
use App\Models\Member;
use App\Models\Country;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\Partner;
use App\Models\Program;
use App\Models\Setting;
use App\Models\Activity;
use ReCaptcha\ReCaptcha;
use App\Models\Testimony;
use App\Models\Volunteer;
use App\Mail\ReplyMessage;
use App\Models\Background;
use App\Models\Sponsorship;
use App\Models\Projectimage;
use App\Models\Video;
use App\Services\ImageUploadService;
use App\Services\InstagramService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class HomeController extends Controller
{
    use StoresOptimizedImages;

    public function redirects(){
        $role = Auth::user()->role;
        if($role ==1){
            $slides = Slide::latest()->get();
            $messages = Message::all();
            // $members = Member::latest()->get();

            return view('admin.dashboard',[
                'slides'=>$slides,
                'messages'=>$messages
                ]);
        }
        else{


            $programs = Program::oldest()->get();
            $about = About::first();
            $homeGallery = DB::table('galleries')->latest()->get();
            $events = DB::table('events')->latest()->get();
            $slides = DB::table('slides')->latest()->get();
            $testimonials = DB::table('testimonies')->latest()->get();
            $staff = DB::table('teams')->orderby('id','asc')->where('display','Yes')->get();

            return view('frontend.home', [
                'programs' =>$programs,
                'homeGallery' =>$homeGallery,
                'events' =>$events,
                'slides' =>$slides,
                'testimonials' =>$testimonials,
                'staff' =>$staff,
                'about' =>$about,
            ]);
        }
    }

    public function index(InstagramService $instagramService){
        $background = Background::latest()->get();
        $programs = Activity::visible()->oldest()->get();
        $about = background::first();
        $mission = About::first();
        $homeGallery = Gallery::latest()->get();
        $slides = Slide::oldest()->get();
        $testimonials = Testimony::latest()->take(3)->get();
        $partners = Partner::oldest()->get();
        $impacts = Impact::where('status', 'Active')->latest()->get();
        if ($impacts->isEmpty()) {
            $impacts = Impact::latest()->take(4)->get();
        }
        $staff = Team::latest()->get();

        $today = Carbon::today()->toDateString();

        $upcomingEvents = Event::where('status', 'Active')
            ->where('date', '>=', $today)
            ->whereNotNull('image')
            ->where('image', '!=', '')
            ->orderBy('date', 'asc')
            ->get();

        $featuredEvent = $upcomingEvents->first();
        $eventIsUpcoming = (bool) $featuredEvent;

        if (! $featuredEvent) {
            $featuredEvent = Event::where('status', 'Active')
                ->whereNotNull('image')
                ->where('image', '!=', '')
                ->orderByRaw('CASE WHEN date IS NULL OR date = "" THEN 1 ELSE 0 END')
                ->orderByDesc('date')
                ->orderByDesc('created_at')
                ->first();
        }

        $instagramPost = $instagramService->getCardPreview();
        $mothers = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('mothers')) {
                $mothers = Mother::where('status', 'Active')->oldest()->take(4)->get();
            }
        } catch (\Throwable $e) {
            $mothers = collect();
        }

        return view('frontend.home', [
            'background' =>$background,
            'programs' =>$programs,
            'homeGallery' =>$homeGallery,
            'featuredEvent' =>$featuredEvent,
            'eventIsUpcoming' =>$eventIsUpcoming,
            'upcomingEvents' =>$upcomingEvents,
            'slides' =>$slides,
            'testimonials' =>$testimonials,
            'partners' =>$partners,
            'impacts' =>$impacts,
            'instagramPost' =>$instagramPost,
            'staff' =>$staff,
            'about' =>$about,
            'mission' =>$mission,
            'mothers' =>$mothers,
        ]);
    }

    public function mothers()
    {
        $mothers = Mother::where('status', 'Active')->oldest()->get();
        $about = background::first();

        return view('frontend.mothers', [
            'mothers' => $mothers,
            'about' => $about,
        ]);
    }

    public function mother($slug)
    {
        $mother = Mother::where('slug', $slug)->where('status', 'Active')->firstOrFail();
        $about = background::first();

        return view('frontend.mother', [
            'mother' => $mother,
            'about' => $about,
        ]);
    }

    public function backgroundDetails(){

        $programs = Program::latest()->get();
        $partners = Partner::oldest()->get();
        $staff = Team::oldest()->get();
        $about = background::first();
        $mission = About::first();
        $testimonials = DB::table('testimonies')->paginate(3);
        $impacts = Impact::where('status', 'Active')->latest()->get();
        if ($impacts->isEmpty()) {
            $impacts = Impact::latest()->take(4)->get();
        }
        return view('frontend.about',[
            'about'=>$about,
            'mission'=>$mission,
            'testimonials' =>$testimonials,
            'programs'=>$programs,
            'partners'=>$partners,
            'staff'=>$staff,
            'impacts'=>$impacts,
        ]);
    }
    public function team(){
        $programs = Program::latest()->get();
        $team = Team::where('category','Administration')->oldest()->get();
        $advisors = Team::where('category','Advisors')->oldest()->get();
        $about = background::first();
        return view('frontend.team',['team'=>$team,'programs'=>$programs,'about'=>$about,'advisors'=>$advisors]);
    }
    public function testimonials(){
        $programs = Program::latest()->get();
        $testimonials = Testimony:: latest()->get();
        $about = background::first();
        return view('frontend.testimonials',['testimonials'=>$testimonials,'programs'=>$programs, 'about'=>$about]);
    }
    public function testimony($id){
        $testimony = testimony::where('id',$id)->first();
        $programs = Program:: latest()->get();
        $about = background::first();
        $testimonials = Testimony:: where('id','!=',$testimony)->paginate(6);
        return view('frontend.testimony',['testimony'=>$testimony, 'programs'=>$programs,'testimonials'=>$testimonials,'about'=>$about]);
    }
    public function showPrograms(){
        $programs = Activity::visible()->oldest()->get();
        $about = background::first();
        return view('frontend.programs',['programs'=>$programs, 'about'=>$about]);
    }
    public function singleProgram($slug){
        $program = Program::with('activities')->where('slug',$slug)->firstOrFail();
        $programs = Program::where('id' ,'!=',$program->id)->oldest()->get();
        $about = background::first();
        $gallery = Gallery::latest()->get();
        $news = News::latest()->paginate(9);
        return view('frontend.activities',['program'=>$program, 'programs'=>$programs, 'about'=>$about, 'gallery'=>$gallery,'news'=>$news]);
    }

    public function project($slug){
        $activity = Activity::visible()->with('images')->where('slug',$slug)->firstOrFail();
        $images = $activity->images;
        $relatedActivities = Activity::visible()->where('id' ,'!=',$activity->id)->oldest()->get();
        $about = background::first();
        $gallery = Gallery::latest()->get();
        $news = News::latest()->paginate(9);

        return view('frontend.activity',['activity'=>$activity, 'relatedActivities'=>$relatedActivities, 
        'about'=>$about, 'gallery'=>$gallery,'images'=>$images,'news'=>$news]);
    }
    public function campaigns(){
        $programs = Program::oldest()->get();
        $about = background::first();
        return view('frontend.campaigns',['about'=>$about,'programs'=>$programs]);
    }
    public function campaign($slug){
        $about = background::first();
        $programs = Program::oldest()->get();
        $testimonials = DB::table('testimonies')->paginate(6);
        return view('frontend.campaign',['about'=>$about, 'testimonials'=>$testimonials,'programs'=>$programs]);
    }

    public function upcomingEvents(){
        $events = Event::where('status','Active')->latest()->get();
        return view('frontend.events',['events'=>$events]);
    }
    
    public function event($slug){
        $event = Event::where('slug', $slug)->firstOrFail();
        return view('frontend.event',['event'=>$event]);
    }
    public function posts(){
        $news = News::latest()->paginate(20);
        $programs = Program::latest()->get();
        $about = background::first();
        return view('frontend.blogs',['news'=>$news,'programs'=>$programs, 'about'=>$about]);
    }

    public function postSingle($slug){
        $blog = News::where('slug', $slug)->firstOrFail();
        $images = $blog->Blogimages()->latest()->get();
        $relatedBlogs = News::where('id', '!=', $blog->id)->latest()->take(6)->get();
        $programs = Program::latest()->get();
        $about = Background::first();

        return view('frontend.blog', [
            'blog' => $blog,
            'relatedBlogs' => $relatedBlogs,
            'programs' => $programs,
            'about' => $about,
            'images' => $images,
        ]);
    }

    public function gallery(){
        $gallery = Image::with('program')->latest()->get();
        $programs = Program::with('images')->latest()->get();

        return view('frontend.gallery', [
            'gallery' => $gallery,
            'programs' => $programs,
        ]);
    }

    public function videos(){
        $videos = Video::with('program')
            ->where('status', 'Active')
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view('frontend.videos', [
            'videos' => $videos,
        ]);
    }

    public function getInvolved(){
        $about = Background::first();

        return view('frontend.get-involved', [
            'about' => $about,
        ]);
    }

    public function contacts(){
        $contact = Setting::all()->first();
        $programs = Program::latest()->get();
        $about = Background::first();
        return view('frontend.contact',['programs'=>$programs,'contact'=>$contact, 'about'=>$about]);
    }


    public function sendMessage(Request $request){

        $validatedData = $request->validate([
            'names' => 'required|max:255',
            'email' => ['required', 'max:255', new \App\Rules\ValidPublicEmail()],
            'message' => 'required'
        ]);
        $blog = Message::firstOrCreate(
            [
                'names' => $validatedData['names'],
                'email' => $validatedData['email'],
                'message' => $validatedData['message'],
            ]
        );
        return redirect()->back()->with('success', 'Your Message has been well submitted. We will get back to you soon');
    }

    public function webMessages(){

        $messages = Message::all();
        return view('admin.dashboard', ['messages'=>$messages]);
    }

    public function messageReply($id){

        $data = Message::find($id);
        return view('admin.emails.messageReply',['data'=>$data]);
    }

    public function sendReply(Request $request)
    {
        $data = [
            'email' => $request->email,
            'reply' => $request->reply,
        ];
        Mail::to($request->email)->send(new ReplyMessage($data));
        return redirect()->back()->with('success', 'Reply sent successfully');
    }


    public function members(){
        $countries = Country::all();
        return view('frontend.becomeMember',[
            'countries'=>$countries,
            ]);
    }
    public function volunteer(){
        return redirect()->route('getInvolved')->withFragment('volunteer');
    }

    public function donate(){
        return redirect()->route('getInvolved');
    }

    public function saveDonation(Request $request){
        $data = new donate();
        $data->names = $request->names;
        $data ->email = $request->email;
        $data ->amount = $request->amount;
        $data ->program_id = $request->program_id;
        $data ->period = $request->period;
        $data ->country = $request->country;

        $stored = $data->save();

        if($stored){
            return redirect()->back()->with('success', 'Thank you for pledging to sponsor our Child. We will get back to you soon for more details!');
        }

    }

    public function saveMember(Request $request){
        $data = new Member();
        $data->names = $request->names;
        $data ->phone = $request->phone;
        $data ->address = $request->address;
        $data ->gender = $request->gender;
        $data ->martual = $request->martual;
        $data ->membership = $request->membership;
        $data ->dateJoined = $request->dateJoined;

        $stored = $data->save();

        if($stored){
            return redirect()->back()->with('success', 'Thank you for your membership. We will get back to you soon for more details');
        }

    }


    public function programDetail($id){
        $data = Program::find($id);
        return view('frontend.programDetails',['data'=>$data]);
    }

    public function setting(){
        $data = Setting::first();
        if($data===null)
        {
            $data = new Setting();
            $data->title = 'Company Name';
            $data->save();
            $data = Setting::first();
        }

        return view('admin.settings', ['data'=>$data]);
    }



    public function saveSetting(Request $request){
        $request->validate([
            'logo' => app(ImageUploadService::class)->validationRules(false, false),
        ]);

        $data = Setting::first();
        $data->company = $request->input('company');
        $data->address = $request->input('address');
        $data->phone = $request->input('phone');
        $data->phone1 = $request->input('phone1');
        $data->email = $request->input('email');
        $data->keywords = $request->input('keywords');
        $data->facebook = $request->input('facebook');
        $data->instagram = $request->input('instagram');
        $data->linkedin = $request->input('linkedin');
        $data->tiktok = $request->input('tiktok');
        $data->instagram_post_url = $request->input('instagram_post_url');
        $data->testimony_reel_url = trim((string) $request->input('testimony_reel_url')) ?: null;
        if (\Illuminate\Support\Facades\Schema::hasColumn('settings', 'whatsapp')) {
            $whatsapp = trim((string) $request->input('whatsapp'));
            if ($whatsapp !== '' && ! Setting::normalizeWhatsapp($whatsapp)) {
                return redirect()->back()->withInput()->with('error', 'The WhatsApp number is not valid. Use a mobile number such as 0782 539 657 or +250 782 539 657.');
            }
            $data->whatsapp = $whatsapp ?: null;
        }
        $data->youtube = $request->input('youtube');
        $data->linktree = $request->input('linktree');
        $data->phone2 = $request->input('phone2');

        app(InstagramService::class)->clearCache();

        try {
            if ($request->hasFile('logo')) {
                $filename = $this->storeOptimizedImage(
                    $request->file('logo'),
                    'images',
                    false,
                    $data->logo
                );
                // Keep leading slash so legacy views that concatenate paths still work.
                $data->logo = '/' . ltrim($filename, '/');
            }
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $data->save();

        return redirect()->back()->with('success', 'Setting has been updated successfully');
    }

    public function about(){
        $data = About::first();
        if($data===null)
        {
            $data = new About();
            $data->vision = 'Alleviate poverty among single-teen mothers in Rutsiro District by providing tailoring trainings';
            $data->save();
            $data = About::first();
        }

        $background = Background::first();
        $ctaImage = $data->backImage ?: ($background->image1 ?? null);

        return view('admin.about', [
            'data' => $data,
            'ctaImage' => $ctaImage,
        ]);
    }

    public function saveAbout(Request $request, $id){
        $request->validate([
            'backImage' => app(ImageUploadService::class)->validationRules(true, false),
        ]);

        $data = About::firstOrFail();
        $data->mission = $request->input('mission');
        $data->vision = $request->input('vision');
        $data->values = $request->input('values');

        try {
            if ($request->hasFile('backImage')) {
                $previousAbout = $data->backImage;
                $background = Background::first();
                $previousBg = $background?->image1;

                $filename = $this->storeOptimizedImage(
                    $request->file('backImage'),
                    'images',
                    true,
                    $previousAbout
                );

                $data->backImage = $filename;

                // Keep frontend CTA band (Background.image1) in sync with this upload.
                if ($background) {
                    if (
                        $previousBg
                        && ltrim($previousBg, '/') !== ltrim((string) $previousAbout, '/')
                        && ltrim($previousBg, '/') !== ltrim($filename, '/')
                    ) {
                        Storage::disk('public')->delete('images/' . ltrim($previousBg, '/'));
                    }
                    $background->image1 = $filename;
                    $background->save();
                }
            }
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $data->save();

        return redirect()->back()->with('success', 'About content and image have been updated successfully');
    }

    public function logoutUser(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function registerUser(){
        return view('frontend.registerUser');
    }

    public function loginUser(){
        return view('frontend.loginUser');
    }

    public function deleteDonation($id){
        $data = Donation::find($id);
        $data->delete($id);
        return redirect()->back()->with('warning','Donation has been deleted!');
    }


}
