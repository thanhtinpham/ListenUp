<?php

namespace Tests\Feature;

use App\Models\Baitest;
use App\Models\Cauhoi;
use App\Models\Loaicauhoi;
use App\Models\Phan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class QuestionTypeTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $user;
    protected $baitest;
    protected $phan;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed Loaicauhoi
        Loaicauhoi::create(['MaLoai' => 'L01', 'TenLoai' => 'Trắc nghiệm']);
        Loaicauhoi::create(['MaLoai' => 'L02', 'TenLoai' => 'Điền từ']);
        Loaicauhoi::create(['MaLoai' => 'L05', 'TenLoai' => 'True/False']);

        // Create Admin
        $this->admin = User::create([
            'UserID' => 'AD12345678',
            'UserName' => 'admin_test',
            'Email' => 'admin@test.com',
            'Password' => Hash::make('password'),
            'Role' => 'admin',
            'Status' => 'active',
        ]);

        // Create User
        $this->user = User::create([
            'UserID' => 'US12345678',
            'UserName' => 'user_test',
            'Email' => 'user@test.com',
            'Password' => Hash::make('password'),
            'Role' => 'user',
            'Status' => 'active',
        ]);

        // Create required relationship objects for Baitest
        $capdo = \App\Models\Capdonghe::create([
            'MaCDN' => 'CDN1234567',
            'TenCDN' => 'Beginner',
            'MoTaCDN' => 'Description'
        ]);

        $chude = \App\Models\Chude::create([
            'MaCD' => 'CD12345678',
            'TenCD' => 'Music',
            'MoTa' => 'Description'
        ]);

        $bando = \App\Models\Bandophieuluu::create([
            'MaBanDo' => 'BD00',
            'TenBanDo' => 'General Topic Map',
            'YeuCauBanDo' => 10,
            'TrangThaiBanDo' => 'Mo',
        ]);

        $this->baitest = Baitest::create([
            'MaBai' => 'BT12345678',
            'TenBai' => 'Test Baitest',
            'MaCD' => $chude->MaCD,
            'MaCDN' => $capdo->MaCDN,
            'TrangThaiBai' => 'Mo',
            'MaBanDo' => $bando->MaBanDo
        ]);

        // Create Phan
        $this->phan = Phan::create([
            'MaPhan' => 'PH12345678',
            'TenPhan' => 'Part 1',
            'MaBai' => 'BT12345678',
            'ThuTuPhan' => 1
        ]);
    }

    public function test_admin_can_create_l01_question()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.phan.cauhoi.store', $this->phan->MaPhan), [
                'MaLoai' => 'L01',
                'NDCauHoi' => 'Multiple choice question test?',
                'CorrectAnswer' => 'A',
                'OptionA' => 'Correct Answer A',
                'OptionB' => 'Incorrect Answer B',
                'OptionC' => 'Incorrect Answer C',
                'OptionD' => 'Incorrect Answer D',
                'ScoreA' => 10,
                'ScoreB' => 0,
                'ScoreC' => 0,
                'ScoreD' => 0,
            ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('cauhoi', [
            'NDCauHoi' => 'Multiple choice question test?',
            'MaLoai' => 'L01'
        ]);

        $cauhoi = Cauhoi::where('NDCauHoi', 'Multiple choice question test?')->first();
        $this->assertCount(4, $cauhoi->phuongancauhoi);
        
        $optA = $cauhoi->phuongancauhoi->where('NDPA', 'A. Correct Answer A')->first();
        $this->assertEquals('Dung', $optA->DapAn);
        $this->assertEquals(10, $optA->Diem);

        $optB = $cauhoi->phuongancauhoi->where('NDPA', 'B. Incorrect Answer B')->first();
        $this->assertEquals('Sai', $optB->DapAn);
        $this->assertEquals(0, $optB->Diem);
    }

    public function test_admin_can_create_l02_fill_in_question()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.phan.cauhoi.store', $this->phan->MaPhan), [
                'MaLoai' => 'L02',
                'NDCauHoi' => 'What is the color of the sun?',
                'DapAnDien' => 'yellow',
                'DiemDien' => 15,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('cauhoi', [
            'NDCauHoi' => 'What is the color of the sun?',
            'MaLoai' => 'L02'
        ]);

        $cauhoi = Cauhoi::where('NDCauHoi', 'What is the color of the sun?')->first();
        $this->assertCount(1, $cauhoi->phuongancauhoi);

        $option = $cauhoi->phuongancauhoi->first();
        $this->assertEquals('yellow', $option->NDPA);
        $this->assertEquals('Dung', $option->DapAn);
        $this->assertEquals(15, $option->Diem);
    }

    public function test_admin_can_create_l05_true_false_question()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.phan.cauhoi.store', $this->phan->MaPhan), [
                'MaLoai' => 'L05',
                'NDCauHoi' => 'Is 1 + 1 = 2?',
                'OptionA_TF' => 'True',
                'OptionB_TF' => 'False',
                'CorrectAnswerTF' => 'A',
                'ScoreA_TF' => 10,
                'ScoreB_TF' => 0,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('cauhoi', [
            'NDCauHoi' => 'Is 1 + 1 = 2?',
            'MaLoai' => 'L05'
        ]);

        $cauhoi = Cauhoi::where('NDCauHoi', 'Is 1 + 1 = 2?')->first();
        $this->assertCount(2, $cauhoi->phuongancauhoi);

        $optA = $cauhoi->phuongancauhoi->where('NDPA', 'A. True')->first();
        $this->assertEquals('Dung', $optA->DapAn);
        $this->assertEquals(10, $optA->Diem);

        $optB = $cauhoi->phuongancauhoi->where('NDPA', 'B. False')->first();
        $this->assertEquals('Sai', $optB->DapAn);
        $this->assertEquals(0, $optB->Diem);
    }

    public function test_admin_can_update_and_convert_question_type()
    {
        // 1. Create as L01
        $this->actingAs($this->admin)
            ->post(route('admin.phan.cauhoi.store', $this->phan->MaPhan), [
                'MaLoai' => 'L01',
                'NDCauHoi' => 'Convert me please',
                'CorrectAnswer' => 'A',
                'OptionA' => 'Original A',
                'OptionB' => 'Original B',
                'OptionC' => 'Original C',
                'OptionD' => 'Original D',
                'ScoreA' => 10,
                'ScoreB' => 0,
                'ScoreC' => 0,
                'ScoreD' => 0,
            ]);

        $cauhoi = Cauhoi::where('NDCauHoi', 'Convert me please')->first();

        // 2. Update to L02 (Fill-in)
        $responseUpdate = $this->actingAs($this->admin)
            ->put(route('admin.cauhoi.update', $cauhoi->MaCauHoi), [
                'MaLoai' => 'L02',
                'NDCauHoi' => 'I am converted to fill-in',
                'DapAnDien' => 'converted answer',
                'DiemDien' => 20
            ]);

        $responseUpdate->assertRedirect();

        $cauhoi->refresh();
        $this->assertEquals('L02', $cauhoi->MaLoai);
        $this->assertEquals('I am converted to fill-in', $cauhoi->NDCauHoi);
        $this->assertCount(1, $cauhoi->phuongancauhoi);
        $this->assertEquals('converted answer', $cauhoi->phuongancauhoi->first()->NDPA);
        $this->assertEquals(20, $cauhoi->phuongancauhoi->first()->Diem);
    }

    public function test_student_test_submission_and_case_insensitive_grading()
    {
        // Create an L02 question
        $cauhoiL02 = Cauhoi::create([
            'MaCauHoi' => 'CH12345678',
            'MaLoai' => 'L02',
            'NDCauHoi' => 'Who is the author of Harry Potter?',
        ]);
        $this->phan->cauhoi()->attach($cauhoiL02->MaCauHoi);
        $cauhoiL02->phuongancauhoi()->create([
            'MaPA' => 'PA12345678',
            'NDPA' => 'J. K. Rowling',
            'DapAn' => 'Dung',
            'Diem' => 10
        ]);

        // Submit test with matching case
        $response1 = $this->actingAs($this->user)
            ->post(route('user.test.submit', $this->baitest->MaBai), [
                'start_time' => time(),
                'question_CH12345678' => 'J. K. Rowling'
            ]);

        $response1->assertRedirect();
        $this->assertDatabaseHas('chitietlambai', [
            'UserID' => $this->user->UserID,
            'SoCauDung' => 1,
            'TongSoCau' => 1
        ]);

        // Submit test with different casing and whitespace
        $response2 = $this->actingAs($this->user)
            ->post(route('user.test.submit', $this->baitest->MaBai), [
                'start_time' => time(),
                'question_CH12345678' => '  j. k. rowling  '
            ]);

        $response2->assertRedirect();
        
        $this->assertEquals(1, \App\Models\Chitietlambai::latest()->first()->SoCauDung);
    }
}
