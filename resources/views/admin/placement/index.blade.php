{{--
    [Cấu hình Bài test đầu vào - index.blade.php]
    Mục đích: Giao diện quản trị cho phép chọn và sắp xếp các bài test từ các chủ đề nghe khác nhau để đưa vào làm bài kiểm tra xếp lớp (Placement Test) đầu vào của học viên.
--}}
@extends('layouts.admin')

@section('title', 'Cấu hình Bài test đầu vào')

@section('admin_content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Cấu hình Bài test đầu vào (Placement Test)</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Danh sách bài test (Không thuộc Map)</h6>
            <p class="mb-0 small text-muted">Chọn các bài test mà hệ thống sẽ dùng để đánh giá năng lực đầu vào của học viên.</p>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.placement.update') }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th width="5%">Chọn</th>
                                <th width="10%">Thứ tự</th>
                                <th>Mã Bài</th>
                                <th>Tên Bài</th>
                                <th>Cấp độ</th>
                                <th>Chủ đề</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($availableTests as $test)
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" name="placement_tests[]" value="{{ $test->MaBai }}" {{ $test->is_placement ? 'checked' : '' }} class="form-check-input placement-checkbox" data-initial-order="{{ $test->placement_order }}" style="width: 20px; height: 20px;">
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary px-3 py-2 text-white" id="badge-{{ $test->MaBai }}" style="font-size: 0.9rem;">-</span>
                                        <input type="hidden" name="placement_order[{{ $test->MaBai }}]" id="input-{{ $test->MaBai }}" value="{{ $test->placement_order }}">
                                    </td>
                                    <td>{{ $test->MaBai }}</td>
                                    <td>{{ $test->TenBai }}</td>
                                    <td>
                                        <span class="badge bg-info text-white">{{ $test->capdonghe ? $test->capdonghe->TenCDN : 'N/A' }}</span>
                                    </td>
                                    <td>{{ $test->chude ? $test->chude->TenCD : 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Lưu cấu hình</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.placement-checkbox');
    let selectedTests = [];
    
    // Khởi tạo danh sách bài test đã được chọn sẵn từ database
    checkboxes.forEach(cb => {
        const maBai = cb.value;
        const initialOrder = cb.getAttribute('data-initial-order');
        if (cb.checked) {
            selectedTests.push({
                maBai: maBai,
                order: initialOrder ? parseInt(initialOrder) : 9999
            });
        }
    });
    
    // Sắp xếp theo thứ tự ban đầu
    selectedTests.sort((a, b) => a.order - b.order);
    selectedTests = selectedTests.map(item => item.maBai);
    
    /**
     * [Cập nhật hiển thị số thứ tự bài test]
     * Duyệt qua danh sách các bài test được tích chọn để cập nhật nhãn số thứ tự hiển thị (badge) và gán giá trị thứ tự vào thẻ input ẩn gửi lên server.
     */
    function updateDisplay() {
        checkboxes.forEach(cb => {
            const maBai = cb.value;
            const badge = document.getElementById('badge-' + maBai);
            const hiddenInput = document.getElementById('input-' + maBai);
            if (badge) {
                badge.innerText = '-';
                badge.className = 'badge bg-secondary px-3 py-2 text-white';
            }
            if (hiddenInput) {
                hiddenInput.value = '';
            }
        });
        
        selectedTests.forEach((maBai, index) => {
            const badge = document.getElementById('badge-' + maBai);
            const hiddenInput = document.getElementById('input-' + maBai);
            const orderNum = index + 1;
            
            if (badge) {
                badge.innerText = orderNum;
                badge.className = 'badge bg-primary px-3 py-2 text-white';
            }
            if (hiddenInput) {
                hiddenInput.value = orderNum;
            }
        });
    }
    
    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            const maBai = this.value;
            if (this.checked) {
                if (!selectedTests.includes(maBai)) {
                    selectedTests.push(maBai);
                }
            } else {
                selectedTests = selectedTests.filter(item => item !== maBai);
            }
            updateDisplay();
        });
    });
    
    updateDisplay();
});
</script>
@endsection
