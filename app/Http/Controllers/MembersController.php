<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembersController extends Controller
{
    public function index()
    {
        $title = 'Members List';
        $members = Member::latest()->paginate(10);
        return view('admin.members.index', compact('members', 'title'));
    }
    public function create()
    {
        $title = 'Add New Member';
        return view('admin.members.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|unique:members,users|exists:users',
            'phone' => 'required|min:10|max:15',
            'address' => 'nullable',
            'user_id' => 'required|exists:users,id|unique:members,users_id'
        ]);

        

        Member::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'user_id' => $request->user_id // Assuming members are linked to the authenticated user
        ]);

        return redirect()->route('members.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $member = Member::findOrFail($id);
        if (!$member) {
            return redirect()->route('admin.members.index')->with('error', 'Anggota tidak ditemukan.');
        }

        $title = 'Edit Member';
        return view('admin.members.edit', compact('member', 'title'));
    }

    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        if (!$member) {
            return redirect()->route('admin.members.index')->with('error', 'Anggota tidak ditemukan.');
        }

        // Validate the request
    {
            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:members,email,' . $member->id,
                'phone' => 'required',
                'address' => 'nullable',
                'user_id' => 'required|exists:users,id|unique:members,users_id'
            ]);

            $member->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'user_id' => $request->user_id // Update user_id to the authenticated user
            ]);

            return redirect()->route('members.index')->with('success', 'Data anggota berhasil diperbarui.');
        }
    }

    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        
        // Check if the member has any related data that needs to be handled before deletion
        // For example, if there are loans or transactions associated with the member, handle them accordingly
        // This is a placeholder for any additional logic you might need before deleting the member

        // Delete the member
        if (!$member) {
            return redirect()->route('members.index')->with('error', 'Anggota tidak ditemukan.');
        }
    
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Anggota berhasil dihapus.');
    }

    //untuk users 

    public function userIndex()
    {
        $title = 'My Profile';
        $member = Member::where('user_id', Auth::id())->first();
        return view('users.members.index', compact('member', 'title'));
    }

    public function userStore(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:255',
            'phone' => 'required|min:10|max:15',
            'address' => 'nullable'
        ]);

        Member::create([
            'name' => $request->name,
            'email' => Auth::user()->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'user_id' => Auth::id() // Assuming members are linked to the authenticated user
        ]);

        return redirect()->route('user.members.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function userEdit($id)
    {
        $member = Member::where('user_id', Auth::id())->first();
        if (!$member) {
            return redirect()->route('user.members.index')->with('error', 'Anggota tidak ditemukan.');
        }

        $title = 'Edit Profile';
        return view('users.members.edit', compact('member', 'title'));
    }

    public function userUpdate(Request $request, $id)
    {
        $member = Member::where('user_id', Auth::id())->first();
        if (!$member) {
            return redirect()->route('user.members.index')->with('error', 'Anggota tidak ditemukan.');
        }

        // Validate the request
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:members,email,' . $member->id,
            'phone' => 'required',
            'address' => 'nullable',
        ]);

        $member->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'user_id' => Auth::id() // Update user_id to the authenticated user
        ]);

        return redirect()->route('user.members.index')->with('success', 'Profil berhasil diperbarui.');
    }

    public function userDestroy($id)
    {
        $member = Member::findOrFail($id);
        
        // Check if the member has any related data that needs to be handled before deletion
        // For example, if there are loans or transactions associated with the member, handle them accordingly
        // This is a placeholder for any additional logic you might need before deleting the member

        // Delete the member
        if (!$member) {
            return redirect()->route('members.index')->with('error', 'Anggota tidak ditemukan.');
        }
    
        $member->delete();
        return redirect()->route('user.members.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
