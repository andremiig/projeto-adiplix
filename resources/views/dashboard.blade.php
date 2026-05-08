<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adiplix | Sistema de Gestão Total</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .task-card { border: none; border-radius: 12px; transition: all 0.3s; }
        .task-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08); }
        .avatar-item { width: 32px; height: 32px; border-radius: 50%; background: #6366f1; color: white; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; margin-left: -10px; border: 2px solid #fff; position: relative; }
        .avatar-item:first-child { margin-left: 0; }
        .cursor-pointer { cursor: pointer; }
        .task-list-scroll { max-height: 200px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 8px; background: #fff; }
        .person-card:hover { background: #fafafa; }
    </style>
</head>

<body>

    <div class="container py-5">
        
        {{-- Área de Mensagens de Feedback --}}
        <div class="row">
            <div class="col-12">
                {{-- Sucesso --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Erro --}}
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4">
                        <i class="bi bi-x-circle-fill me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Warning --}}
                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold">Gestão Adiplix</h2>
                <p class="text-muted">Controle total de pessoas e tarefas.</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalPessoa">
                    <i class="bi bi-person-plus"></i> Nova Pessoa
                </button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTarefa">
                    <i class="bi bi-plus-lg"></i> Nova Tarefa
                </button>
            </div>
        </div>

        <div class="row g-4">
            {{-- Coluna de Pessoas --}}
            <div class="col-lg-4">
                <h5 class="fw-bold mb-4">Membros da Equipe</h5>
                @foreach($people as $person)
                    <div class="card person-card mb-3 border-0 shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="cursor-pointer flex-grow-1" data-bs-toggle="modal" data-bs-target="#personModal{{ $person->id }}">
                                <h6 class="fw-bold mb-1">{{ $person->name }}</h6>
                                <small class="text-muted">{{ $person->email }}</small>
                                <div class="mt-2">
                                    <small class="text-primary">{{ $person->tasks->count() }} tarefa(s)</small>
                                </div>
                            </div>
                            <div class="d-flex gap-1 ms-2">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editPersonModal{{ $person->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('people.destroy', $person->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Excluir pessoa?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Coluna de Tarefas --}}
            <div class="col-lg-8">
                <h5 class="fw-bold mb-4">Quadro de Tarefas</h5>
                <div class="row g-3">
                    @foreach($tasks as $task)
                        <div class="col-md-6">
                            <div class="card task-card h-100 p-4 shadow-sm">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editTaskModal{{ $task->id }}">
                                        <i class="bi bi-pencil-square"></i> Editar
                                    </button>
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Excluir tarefa?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#taskModal{{ $task->id }}">
                                    <h5 class="fw-bold">{{ $task->title }}</h5>
                                    <p class="text-muted small text-truncate">{{ $task->description }}</p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                    <div class="d-flex">
                                        @foreach($task->people as $p)
                                            <div class="avatar-item" title="{{ $p->name }}">
                                                {{ strtoupper(substr($p->name, 0, 1)) }}
                                            </div>
                                        @endforeach
                                    </div>
                                    <small class="text-muted">{{ $task->created_at->format('d/m') }}</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- MODAIS GERAIS (Cadastro) --}}
    <div class="modal fade" id="modalPessoa" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('people.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="fw-bold">Cadastrar Pessoa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text" name="name" class="form-control" placeholder="Ex: João Silva" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">E-mail</label>
                            <input type="email" name="email" class="form-control" placeholder="joao@exemplo.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-primary">Atribuir Tarefas Iniciais</label>
                            <div class="task-list-scroll p-2">
                                @foreach($tasks as $task)
                                    <div class="form-check border-bottom py-2 ms-1">
                                        <input class="form-check-input" type="checkbox" name="tasks[]" value="{{ $task->id }}" id="new_person_t{{ $task->id }}">
                                        <label class="form-check-label" for="new_person_t{{ $task->id }}">
                                            {{ $task->title }}
                                        </label>
                                    </div>
                                @endforeach
                                @if($tasks->isEmpty())
                                    <small class="text-muted d-block text-center">Nenhuma tarefa cadastrada.</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary w-100">Salvar Pessoa</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalTarefa" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header"><h5 class="fw-bold">Nova Tarefa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label">Título</label><input type="text" name="title" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">Descrição</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-primary">Responsáveis</label>
                            <div class="task-list-scroll p-2">
                                @foreach($people as $person)
                                    <div class="form-check border-bottom py-2 ms-1">
                                        <input class="form-check-input" type="checkbox" name="people[]" value="{{ $person->id }}" id="new_task_p{{ $person->id }}">
                                        <label class="form-check-label" for="new_task_p{{ $person->id }}">{{ $person->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer"><button class="btn btn-primary w-100">Criar tarefa</button></div>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAIS EM LOOP --}}
    @foreach($tasks as $task)
        {{-- Visualizar Tarefa --}}
        <div class="modal fade" id="taskModal{{ $task->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header"><h5 class="fw-bold">{{ $task->title }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <p>{{ $task->description }}</p>
                        <h6 class="fw-bold mt-4">Responsáveis</h6>
                        @forelse($task->people as $p)
                            <div class="d-flex align-items-center gap-2 mb-2 p-2 border rounded">
                                <div class="avatar-item m-0">{{ strtoupper(substr($p->name, 0, 1)) }}</div>
                                <span>{{ $p->name }}</span>
                            </div>
                        @empty
                            <div class="text-muted">Nenhum responsável.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Editar Tarefa --}}
        <div class="modal fade" id="editTaskModal{{ $task->id }}" tabindex="-1">
            <div class="modal-dialog">
                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header"><h5 class="fw-bold">Editar Tarefa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                        <div class="modal-body">
                            <div class="mb-3"><label class="form-label">Título</label><input type="text" name="title" class="form-control" value="{{ $task->title }}" required></div>
                            <div class="mb-3"><label class="form-label">Descrição</label><textarea name="description" class="form-control" rows="3">{{ $task->description }}</textarea></div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-primary">Vincular Pessoas</label>
                                <div class="task-list-scroll p-2">
                                    @foreach($people as $person)
                                        <div class="form-check border-bottom py-2">
                                            <input class="form-check-input" type="checkbox" name="people[]" value="{{ $person->id }}" id="et{{ $task->id }}p{{ $person->id }}" {{ $task->people->contains($person->id) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="et{{ $task->id }}p{{ $person->id }}">{{ $person->name }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer"><button type="submit" class="btn btn-primary w-100">Atualizar Tarefa</button></div>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    @foreach($people as $person)
        {{-- Visualizar Pessoa --}}
        <div class="modal fade" id="personModal{{ $person->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-item m-0">{{ strtoupper(substr($person->name, 0, 1)) }}</div>
                            <div><h5 class="fw-bold mb-0">{{ $person->name }}</h5><small class="text-muted">{{ $person->email }}</small></div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <h6 class="fw-bold mb-3">Tarefas atribuídas</h6>
                        @forelse($person->tasks as $t)
                            <div class="border rounded p-3 mb-2 d-flex justify-content-between align-items-center">
                                <div><div class="fw-semibold">{{ $t->title }}</div><small class="text-muted">{{ $t->description }}</small></div>
                                <span class="badge {{ $t->status ? 'bg-success' : 'bg-warning text-dark' }}">{{ $t->status ? 'Concluída' : 'Pendente' }}</span>
                            </div>
                        @empty
                            <p class="text-muted text-center">Nenhuma tarefa atribuída.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Editar Pessoa --}}
        <div class="modal fade" id="editPersonModal{{ $person->id }}" tabindex="-1">
            <div class="modal-dialog">
                <form action="{{ route('people.update', $person->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header"><h5 class="fw-bold">Editar Pessoa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                        <div class="modal-body">
                            <div class="mb-3"><label class="form-label">Nome</label><input type="text" name="name" class="form-control" value="{{ $person->name }}" required></div>
                            <div class="mb-3"><label class="form-label">E-mail</label><input type="email" name="email" class="form-control" value="{{ $person->email }}" required></div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-primary">Vincular Tarefas</label>
                                <div class="task-list-scroll p-2">
                                    @foreach($tasks as $task)
                                        <div class="form-check border-bottom py-2">
                                            <input class="form-check-input" type="checkbox" name="tasks[]" value="{{ $task->id }}" id="edit_p{{ $person->id }}_t{{ $task->id }}" {{ $person->tasks->contains($task->id) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="edit_p{{ $person->id }}_t{{ $task->id }}">{{ $task->title }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer"><button class="btn btn-primary w-100">Salvar alterações</button></div>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>