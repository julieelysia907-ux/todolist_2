<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Task Manager</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 min-h-screen p-6 text-white">

<div class="max-w-3xl mx-auto">

  <!-- HEADER -->
  <div class="mb-6">
    <h1 class="text-3xl font-bold">Task Manager</h1>
    <p class="text-gray-400 text-sm">Kelola tugas dengan lebih terstruktur</p>
  </div>

  <!-- FORM -->
  <div class="bg-slate-800/70 backdrop-blur p-5 rounded-2xl shadow-lg mb-8 border border-slate-700">
    <form action="/tasks" method="POST">
      @csrf

      <div class="flex flex-col gap-4">

        <input type="text" name="title" required
          placeholder="Apa yang harus kamu kerjakan?"
          class="bg-slate-700 p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">

        <div class="flex gap-3 flex-wrap">

          <input type="date" name="due_date"
            class="flex-1 bg-slate-700 p-2 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">

          <select name="category"
            class="flex-1 bg-slate-700 p-2 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
            <option value="">Kategori</option>
            <option value="Modul Ajar">Modul Ajar</option>
            <option value="Infrastruktur Lab">Infrastruktur Lab</option>
            <option value="Administrasi">Administrasi</option>
          </select>

          <button class="bg-blue-500 px-5 rounded-xl font-semibold hover:bg-blue-600 transition">
            Tambah
          </button>

        </div>
      </div>
    </form>
  </div>

  <!-- LIST -->
  <div class="space-y-4">
    @foreach ($tasks as $task)

    <div class="group bg-slate-800/60 backdrop-blur p-4 rounded-2xl border border-slate-700 hover:border-blue-500 transition flex justify-between items-start">

      <!-- LEFT -->
      <div class="flex gap-4">

        <!-- TOGGLE -->
        <form action="/tasks/{{ $task->id }}" method="POST">
          @csrf
          @method('PATCH')

          <button class="w-6 h-6 mt-1 rounded-full border flex items-center justify-center
            transition
            {{ $task->is_completed ? 'bg-green-500 border-green-500 scale-110' : 'border-gray-500 hover:border-green-400' }}">
            {!! $task->is_completed ? '✓' : '' !!}
          </button>
        </form>

        <!-- CONTENT -->
        <div>
          <p class="text-lg font-medium
            {{ $task->is_completed ? 'line-through text-gray-500' : '' }}">
            {{ $task->title }}
          </p>

          <div class="flex gap-2 mt-2 text-xs flex-wrap">

            @if($task->category)
            <span class="px-2 py-1 rounded-full bg-blue-500/20 text-blue-400">
              {{ $task->category }}
            </span>
            @endif

            @if($task->due_date)
              @php
                $isOverdue = strtotime($task->due_date) < time() && !$task->is_completed;
              @endphp

              <span class="px-2 py-1 rounded-full
                {{ $isOverdue ? 'bg-red-500/20 text-red-400' : 'bg-yellow-500/20 text-yellow-400' }}">
                {{ date('d M Y', strtotime($task->due_date)) }}
              </span>
            @endif

          </div>
        </div>

      </div>

      <!-- DELETE -->
      <form action="/tasks/{{ $task->id }}" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit"
          class="opacity-0 group-hover:opacity-100 transition
          text-red-400 hover:text-red-600 text-lg font-bold">
          ✕
        </button>
      </form>

    </div>

    @endforeach
  </div>

</div>

</body>
</html>