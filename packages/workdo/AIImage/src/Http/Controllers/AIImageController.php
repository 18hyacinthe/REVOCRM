<?php

namespace Workdo\AIImage\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\ApikeySetiings;
use Illuminate\Support\Facades\Auth;
use Workdo\AIImage\Entities\AIImageUtility;
use Workdo\AIImage\Entities\AiImage;
use Orhanerday\OpenAi\OpenAi;
use Illuminate\Support\Str;
use Workdo\AIImage\Events\ImageGenerat;

class AIImageController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $data = AiImage::where("created_by", \Auth::user()->id)->where('workspace', getActiveWorkSpace())->orderBy('id', 'desc')->get();
        $ImageStyle = $this->ImageStyle();
        $ImageMedium = $this->ImageMedium();
        $ImageMood = $this->ImageMood();
        $resolution = $this->resolution();
        $max_results = $this->max_results();
        return view('aiimage::image.index', compact('data', 'ImageStyle', 'ImageMedium', 'ImageMood', 'resolution', 'max_results'));
    }
    public function generate(Request $request)
    {
        if ($request->ajax()) {

            if (\Auth::user()->isAbleTo('ai image generate')) {
                $key_data = ApikeySetiings::inRandomOrder()->limit(1)->first();
                if ($key_data) {
                    $open_ai = new OpenAi($key_data->key);
                } else {
                    $data['status'] = 'error';
                    $data['message'] = __('Please set proper configuration for Api Key');
                    return $data;
                }
                $max_res = (int)$request->max_results;
                if ($request->img_type == 0) {
                    $image_prompt = $request->title;
                } else {
                    $image_prompt = "Create a digital art with following description: " . $request->title . "\n\nSet art style as: " . $request->style . "\n\nSet art medium as: " . $request->medium . "\n\nSet art mood as: " . $request->mood . "\n\n";
                }

                $complete = $open_ai->image([
                    'prompt' => $image_prompt,
                    'size' => $request->resolution,
                    'n' => $max_res,
                    "response_format" => "url",
                ]);

                $ai_response = json_decode($complete, true);

                if (isset($ai_response['data'])) {
                    if (count($ai_response['data']) > 1) {
                        foreach ($ai_response['data'] as $key => $value) {
                            $url = $value['url'];

                            $name = Str::random(10) . '.png';
                            $uplaod = AIImageUtility::multi_ai_upload_file($url, $name, 'ai_image');
                            if ($uplaod['flag'] == 1) {
                                $store = new AiImage();
                                $store->name = $request->name . '-' . $key;
                                $store->description = $request->title;
                                $store->resolution = $request->resolution;
                                $store->image = $uplaod['url'];
                                $store->workspace = getActiveWorkSpace();
                                $store->created_by = auth()->user()->id;
                                $store->save();
                            } else {
                                $message = $uplaod['msg'];
                                $data['status'] = 'error';
                                $data['message'] = $message;
                                return $data;
                            }
                        }
                        $data['status'] = 'success';
                        return $data;
                    } else {
                        $url = $ai_response['data'][0]['url'];
                        $name = Str::random(10) . '.png';
                        $uplaod = AIImageUtility::upload_ai_file($url, $name, 'ai_image');
                        if ($uplaod['flag'] == 1) {
                            $store = new AiImage();
                            $store->name = $request->name;
                            $store->description = $request->title;
                            $store->resolution = $request->resolution;
                            $store->image = $uplaod['url'];
                            $store->workspace = getActiveWorkSpace();
                            $store->created_by = auth()->user()->id;
                            $store->save();
                            $data['status'] = 'success';
                        } else {
                            $message = $uplaod['msg'];
                            $data['status'] = 'error';
                            $data['message'] = $message;
                        }
                        return $data;
                    }
                } else {
                    $message = $ai_response['error']['message'];
                    $data['status'] = 'error';
                    $data['message'] = $message;
                    return $data;
                }

                event(new ImageGenerat($request));
            } else {
                $data['status'] = 'error';
                $data['message'] = __('Permission Denied.');
                return $data;
            }
        }
    }
    public function history(Request $request)
    {

    if (\Auth::user()->isAbleTo('image history manage')) {

            $images = AiImage::where('created_by', auth()->user()->id)->where('workspace', getActiveWorkSpace())->orderBy('id', 'desc')->get();
            foreach ($images as $value) {
                $value->created_on = date('M j, Y H:i', strtotime($value->created_at));
            }
            return view('aiimage::image.history', compact('images'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }
    public function destroy($id)
    {
        if (\Auth::user()->isAbleTo('image history delete')) {
            $data = AiImage::where('id', $id)->first();
            if ($data) {
                try {
                    delete_file($data->image);
                } catch (\Exception $e) {
                }
                $data->delete();
                return redirect()->back()->with('success', __('Image successfully deleted .'));
            } else {
                return redirect()->back()->with('error', __('Something is wrong.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }
    public function ImageStyle()
    {
        $arrImageStyle = [
            'none' => __('None'),
            'abstract' => __('Abstract'),
            'anime' => __('Anime'),
            'pop art' => __('Pop Art'),
            '3d render' => __('3D Render'),
            'renaissance' => __('Renaissance'),
            'line art' => __('Line Art'),
            'digital art' => __('Digital Art'),
            'modern' => __('Modern'),
            'art deco' => __('Art Deco'),
            'pixel art' => __('Pixel Art'),
            'origami' => __('Origami'),
            'cartoon' => __('Cartoon'),
            'illustration' => __('Illustration'),
            'retro' => __('Retro'),
            'photography' => __('Photography'),
            'vaporwave' => __('Vaporwave'),
            'pencil drawing' => __('Pencil Drawing'),
            'realistic' => __('Realistic'),
            'minimalism' => __('Minimalism')
        ];

        return $arrImageStyle;
    }
    public function ImageMedium()
    {
        $ImageMedium = [
            'none' => __('None'),
            'pencil' => __('Pencil'),
            'acrylic' => __('Acrylic'),
            'canvas' => __('Canvas'),
            'glass' => __('Glass'),
            'charcoal' => __('Charcoal'),
            'watercolor' => __('Watercolor'),
            'crayon' => __('Crayon'),
            'ink' => __('Ink'),
            'wood panel' => __('Wood Panel'),
            'paster' => __('Pastel'),
            'classic oil' => __('Classic Oil'),
            'chalk' => __('Chalk'),
            'spray paint' => __('Spray Paint')

        ];

        return $ImageMedium;
    }
    public function ImageMood()
    {
        $ImageMood = [
            'none' => __('None'),
            'colorful' => __('Colorful'),
            'dark' => __('Dark'),
            'agressive' => __('Agressive'),
            'boring' => __('Boring'),
            'chilling' => __('Chilling'),
            'calm' => __('Calm'),
            'cheerful' => __('Cheerful'),
            'neutral' => __('Neutral'),
            'angry' => __('Angry'),
            'happy' => __('Happy'),
            'bright' => __('Bright')

        ];

        return $ImageMood;
    }
    public function resolution()
    {
        $resolution = [
            '256x256' => '[256x256] ' . __('Small Image'),
            '512x512' => '[512x512] ' . __('Medium Image'),
            '1024x1024' => '[1024x1024] ' . __('Large Image')

        ];

        return $resolution;
    }
    public function max_results()
    {
        $max_results = [
            '1' => 1,
            '2' => 2,
            '3' => 3,
            '4' => 4,
            '5' => 5

        ];

        return $max_results;
    }
}
