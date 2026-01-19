@extends('layouts.app')

@section('title', 'Aplikasi Kalkulator')

@section('header_title', 'Aplikasi Kalkulator')

@section('header_subtitle', 'Penjumlahan, Pengurangan, Perkalian, Pembagian')

@section('content')
<div class="row">
  <div class="col-md-6 offset-md-3">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title mb-0">Kalkulator Sederhana</h4>
      </div>
      <div class="card-body">
        <div id="message" class="alert d-none" role="alert"></div>

        <div id="result" class="alert alert-success d-none" role="alert"></div>

        <form id="calculator-form">
          <div class="mb-3">
            <label class="form-label">Angka Pertama (a)</label>
            <input
              type="text"
              name="a"
              id="input-a"
              class="form-control"
              placeholder="Masukkan angka pertama"
            >
          </div>
          <div class="mb-3">
            <label class="form-label">Angka Kedua (b)</label>
            <input
              type="text"
              name="b"
              id="input-b"
              class="form-control"
              placeholder="Masukkan angka kedua"
            >
          </div>

          <div class="mb-3">
            <label class="form-label d-block">Pilih Operasi</label>
            <div class="d-flex align-items-center">
              <div class="btn-group me-3" role="group">
                <button type="button" class="btn btn-primary op-btn" data-op="+">+</button>
                <button type="button" class="btn btn-primary op-btn" data-op="-">-</button>
                <button type="button" class="btn btn-primary op-btn" data-op="*">&times;</button>
                <button type="button" class="btn btn-primary op-btn" data-op="/">/</button>
              </div>
              <button type="button" id="reset-btn" class="btn btn-outline-secondary">
                Reset
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('calculator-form');
  var inputA = document.getElementById('input-a');
  var inputB = document.getElementById('input-b');
  var messageEl = document.getElementById('message');
  var resultEl = document.getElementById('result');
  var opButtons = document.querySelectorAll('.op-btn');
  var resetBtn = document.getElementById('reset-btn');
  var currentOp = null;

  function showMessage(type, text) {
    messageEl.classList.remove('d-none', 'alert-danger', 'alert-success');
    messageEl.classList.add(type === 'error' ? 'alert-danger' : 'alert-success');
    messageEl.textContent = text;
  }

  function clearMessage() {
    messageEl.classList.add('d-none');
    messageEl.textContent = '';
  }

  function showResult(text) {
    resultEl.classList.remove('d-none');
    resultEl.textContent = 'Hasil: ' + text;
  }

  function clearResult() {
    resultEl.classList.add('d-none');
    resultEl.textContent = '';
  }

  function calculate() {
    clearMessage();
    clearResult();

    if (!currentOp) return;

    var a = inputA.value.trim();
    var b = inputB.value.trim();
    
    // Jika input belum lengkap, jangan tampilkan error dulu kecuali dipaksa (tidak dalam kasus live update)
    // Tapi untuk UX yang baik, jika input kosong saat live update, kita cukup hilangkan hasil saja.
    if (a === '' || b === '') {
      return;
    }

    var aNum = parseFloat(a);
    var bNum = parseFloat(b);

    if (isNaN(aNum) || isNaN(bNum)) {
      // showMessage('error', 'Input harus berupa angka.');
      return;
    }

    if (currentOp === '/' && bNum === 0) {
      showMessage('error', 'Tidak boleh membagi dengan nol.');
      return;
    }

    var hasil;

    if (currentOp === '+') {
      hasil = aNum + bNum;
    } else if (currentOp === '-') {
      hasil = aNum - bNum;
    } else if (currentOp === '*') {
      hasil = aNum * bNum;
    } else if (currentOp === '/') {
      hasil = aNum / bNum;
    }

    var ekspresi = aNum + ' ' + currentOp + ' ' + bNum + ' = ' + hasil;
    showResult(ekspresi);
  }

  function setActiveOp(op) {
    currentOp = op;
    opButtons.forEach(function(btn) {
      if (btn.getAttribute('data-op') === op) {
        btn.classList.add('active');
      } else {
        btn.classList.remove('active');
      }
    });
  }

  if (form) {
    form.addEventListener('submit', function (event) {
      event.preventDefault();
    });
  }

  // Tambahkan event listener untuk input
  inputA.addEventListener('input', calculate);
  inputB.addEventListener('input', calculate);

  opButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var op = btn.getAttribute('data-op');
      setActiveOp(op);
      
      // Saat tombol operator diklik, kita validasi juga kalau kosong
      var a = inputA.value.trim();
      var b = inputB.value.trim();

      if (a === '' || b === '') {
        showMessage('error', 'Angka pertama dan kedua harus diisi.');
        return;
      }
      
      calculate();
    });
  });

  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      inputA.value = '';
      inputB.value = '';
      currentOp = null;
      opButtons.forEach(function(btn) {
        btn.classList.remove('active');
      });
      clearMessage();
      clearResult();
      inputA.focus();
    });
  }
});
</script>
@endpush

@endsection

