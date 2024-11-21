<?php

namespace Workdo\BackupRestore\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Workdo\BackupRestore\Entities\BackupRestoreLog;
use ZipArchive;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Illuminate\Support\Facades\File;
use Workdo\BackupRestore\DataTables\BackupAndRestoreDataTable;

class BackupRestoreController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(BackupAndRestoreDataTable $dataTable)
    {
        if (module_is_active('BackupRestore')) {
            if (Auth::user()->isAbleTo('backup&restore manage')) {
                return $dataTable->render('backup-restore::backup-restore.index');
            } else {
                return redirect()->back()->with('error', __('Permission Denied!'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied!'));
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        if (Auth::user()->isAbleTo('backup&restore create')) {
            return view('backup-restore::backup-restore.create');
        } else {
            return redirect()->back()->with('error', __('Permission Denied!'));
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        try {
            if ($request['files'] != 'on' && $request->database != 'on') {
                session()->flash('error', __('Please select an option.'));
                return response()->json();

            } else if ($request['files'] == 'on' && $request->database != 'on') {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'file_name' => 'required|string|max:255',
                    ]
                );
    
                if ($validator->fails()) {
                    session()->flash('error', __('File name field is required.'));
                    return response()->json();
                }
            } else if ($request['files'] != 'on' && $request->database == 'on') {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'database_name' => 'required|string|max:255',
                    ]
                );
        
                if ($validator->fails()) {
                    session()->flash('error', __('Database name field is required.'));
                    return response()->json();

                }
            } else if ($request['files'] == 'on' && $request->database == 'on') {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'file_name'     => 'required|string|max:255',
                        'database_name' => 'required|string|max:255',
                    ]
                );
        
                if ($validator->fails()) {
                    $msg = $validator->getMessageBag();
                    session()->flash('error', $msg->first());
                    return response()->json();
                }
            }
    
            if ($request['files'] == 'on') {
                try {
                    $backupPath = base_path('uploads');
    
                    $appUrlSubdirectory = 'Files_Backup';
                    $backupPath .= '/' . $appUrlSubdirectory;
    
                    if (!file_exists($backupPath)) {
                        mkdir($backupPath, 0777, true);
                    }
    
                    // $filename = $request->file_name . '_' . date('YmdHis') . '.zip';
                    $filename = $this->getUniqueFileName($backupPath, $request->file_name, 'file');
                    $backupFilePath = $backupPath . '/' . $filename;
    
                    ini_set('max_execution_time', 600);
    
                    // Create the ZIP archive
                    $zip = new ZipArchive();
                    if ($zip->open($backupFilePath, ZipArchive::CREATE) === true) {
    
                        $pathsToBackup = [
                            base_path(),
                        ];
    
                        foreach ($pathsToBackup as $path) {
                            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path), RecursiveIteratorIterator::SELF_FIRST);
    
                            foreach ($files as $file) {
                                $filePath = $file->getPathname();
                                $relativePath = substr($filePath, strlen($path) + 1);
                                $getedFilename = $file->getFilename();
                                $fileExtension = pathinfo($getedFilename, PATHINFO_EXTENSION);
    
                                if (!in_array($getedFilename, ['.', '..']) && $fileExtension !== 'zip') {
                                    if ($file->isFile()) {
                                        $zip->addFile($filePath, $relativePath);
                                    } elseif ($file->isDir()) {
                                        $zip->addEmptyDir($relativePath);
                                    }
                                }
                            }
                        }
    
                        if ($zip->close()) {
                            File::chmod($backupFilePath, 0777);
                            DB::table('backup_restore_logs')->insert([
                                'file_name'     => $filename,
                                'type'          => 'File',
                                'created_by'    => Auth::user()->id,
                                "created_at"    => date('Y-m-d H:i:s'),
                                "updated_at"    => date('Y-m-d H:i:s')
                            ]);
                            $fileStatus = true;
                        }
                        File::chmod($backupPath, 0777);
                    } else {
                        $fileStatus = false;
                    }
                } catch (\Exception $e) {
                    $fileStatus = false;
                }
            }
    
            if ($request->database == 'on') {
                try {
                    $backupPath = base_path('uploads');
                    $appUrlSubdirectory = 'Database_Backup';
                    $backupPath .= '/' . $appUrlSubdirectory;
        
                    if (!file_exists($backupPath)) {
                        mkdir($backupPath, 0777, true);
                    }
        
                    $filename = $this->getUniqueFileName($backupPath, $request->database_name, 'database');
                    $backupFilePath = $backupPath . '/' . $filename;
        
                    $databaseName = config('database.connections.mysql.database');
                    $username = config('database.connections.mysql.username');
                    $password = config('database.connections.mysql.password');
        
                    $command = "mysqldump -u {$username} -p{$password} {$databaseName} > {$backupFilePath}";
                    shell_exec($command);
        
                    File::chmod($backupPath, 0777);
                    File::chmod($backupFilePath, 0777);
        
                    $this->saveDatabaseBackupInformation($filename);
                    $databaseStatus = true;
                } catch (\Exception $e) {
                    $databaseStatus = false;
                }
            }
            if ($request['files'] == 'on' && $request->database != 'on') {
                $massage = $fileStatus == true ? __('Files have been backed up successfully.') : __('Something went wrong please try again.');
                session()->flash($fileStatus == true ? 'success' : 'error', $massage);
                return response()->json();

            } else if ($request['files'] != 'on' && $request->database == 'on') {
                $massage = $databaseStatus == true ? __('The database has been backed up successfully.') : __('Something went wrong please try again.');
                session()->flash($databaseStatus == true ? 'success' : 'error', $massage);
                return response()->json();

            } else if ($request['files'] == 'on' && $request->database == 'on') {
                if ($fileStatus == true && $databaseStatus == true) {
                    $status     = true;
                    $massage    = __('Data has been backed up successfully.');
                } else if ($fileStatus == true && $databaseStatus == false) {
                    $status     = true;
                    $massage    = __('Files have been backed up successfully,') . '<br> <span style="color: red;">' . __('The database is not backed up.') . '</span>';
                } else if ($fileStatus == false && $databaseStatus == true) {
                    $status     = true;
                    $massage    = __('The database has been backed up successfully,') . '<br> <span style="color: red;">' . __('Files are not backed up.') . '</span>';
                } else {
                    $status     = false;
                    $massage    = __('Something went wrong please try again');
                }
                session()->flash($status == true ? 'success' : 'error', $massage);
                return response()->json();
            }
        } catch (\Throwable $th) {
            session()->flash('error', __('Something went wrong please try again.'));
            return response()->json();
        }
    }

    private function saveDatabaseBackupInformation($filename)
    {
        DB::table('backup_restore_logs')->insert([
            'file_name'     => $filename,
            'type'          => 'Database',
            'created_by'    => Auth::user()->id,
            "created_at"    => date('Y-m-d H:i:s'),
            "updated_at"    => date('Y-m-d H:i:s')
        ]);
    }

    private function getUniqueFileName($backupPath, $baseFileName, $type)
    {
        $extension = $type == 'file' ? '.zip' : '.sql';
        $fileName = $baseFileName . $extension;
        $counter = 1;

        // Check if the file or the record already exists
        while (file_exists($backupPath . '/' . $fileName) || DB::table('backup_restore_logs')->where('file_name', $fileName)->exists()) {
            if ($type == 'file') {
                $fileName = $baseFileName . '(' . $counter . ')' . $extension;
            } else {
                $fileName = $baseFileName . '_' . $counter . $extension;
            }
            
            $counter++;
        }

        return $fileName;
        
    }
    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return redirect()->back()->with('error', __('Permission Denied!'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('backup-restore::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {

        if (Auth::user()->isAbleTo('backup&restore delete')) {
            $backup_file = BackupRestoreLog::find($id);
            if ($backup_file->type == 'File') {
                $filePath = 'uploads/Files_Backup' . '/' . $backup_file->file_name;
            } elseif ($backup_file->type == 'Database') {
                $filePath = 'uploads/Database_Backup' . '/' . $backup_file->file_name;
            }

            if (File::exists($filePath)) {
                File::delete($filePath);
            }
            $backup_file->delete();

            return redirect()->back()->with('success', __('Backup file has been deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied!'));
        }
    }
}
