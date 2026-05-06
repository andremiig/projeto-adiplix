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
        .task-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.08); }
        .avatar-item { 
            width: 32px; height: 32px; border-radius: 50%; background: #6366f1; 
            color: white; display: flex; align-items: center; justify-content: center; 
            font-size: 0.75rem; margin-left: -10px; border: 2px solid #fff;
        }
        .avatar-item:first-child { margin-left: 0; }
        .cursor-pointer { cursor: pointer; }
        .task-list-scroll { max-height: 200px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 8px; background: #fff; }
    </style>
</head>
<body>

<div class="container py-5">
    <!-- Header -->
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
        <!-- LISTA DE PESSOAS -->
        <div class="col-lg-4">
            <h5 class="fw-bold mb-4">Membros da Equipe</h5>
            @foreach($people as $person)
            <div class="card mb-2 border-0 shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold">{{ $person->name }}</h6>
                        <small class="text-muted">{{ $person->email }}</small>
                    </div>
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm btn-light border text-primary" onclick="editPerson({{ json_encode($person) }})"><i class="bi bi-pencil"></i></button>
                        <form action="{{ route('people.destroy', $person->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- QUADRO DE TAREFAS -->
        <div class="col-lg-8">
            <h5 class="fw-bold mb-4">Quadro de Tarefas</h5>
            <div class="row g-3">
                @foreach($tasks as $task)
                <div class="col-md-6">
                    <div class="card task-card h-100 p-4 shadow-sm">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="badge rounded-pill {{ $task->status ? 'bg-success' : 'bg-warning' }}">
                                {{ $task->status ? 'Concluída' : 'Pendente' }}
                            </span>
                        </div>
                        <h5 class="fw-bold">{{ $task->title }}</h5>
                        <p class="text-muted small">{{ $task->description }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <div class="d-flex">
                                @foreach($task->people as $p)
                                    <div class="avatar-item" title="{{ $p->name }}">{{ strtoupper(substr($p->name, 0, 1)) }}</div>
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

<!-- MODAL: NOVA PESSOA (CORRIGIDO) -->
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
                        <label class="form-label small fw-bold">Nome</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">E-mail</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-primary">Atribuir Tarefas</label>
                        <div class="task-list-scroll p-2">
                            @foreach($tasks as $task)
                            <div class="form-check p-2 border-bottom">
                                <input class="form-check-input ms-0 me-2" type="checkbox" name="tasks[]" value="{{ $task->id }}" id="task_{{ $task->id }}">
                                <label class="form-check-label d-flex justify-content-between cursor-pointer" for="task_{{ $task->id }}">
                                    <span>{{ $task->title }}</span>
                                    <small class="{{ $task->status ? 'text-success' : 'text-warning' }}">
                                        {{ $task->status ? 'OK' : '...' }}
                                    </small>
                                </label>
                            </div>
                            @endforeach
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

<!-- MODAL: NOVA TAREFA -->
<!-- MODAL: NOVA TAREFA -->
<div class="modal fade" id="modalTarefa" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="fw-bold">Nova Tarefa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Título</label>
                        <input type="text" name="title" class="form-control" placeholder="Ex: Relatório Mensal" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Descrição</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Detalhes da atividade..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-primary d-block mb-2">Atribuir Responsáveis</label>
                        <!-- Lista de pessoas com scroll -->
                        <div class="task-list-scroll p-2 shadow-sm">
                            @foreach($people as $person)
                            <div class="form-check p-2 border-bottom">
                                <input class="form-check-input ms-0 me-2" type="checkbox" name="people[]" value="{{ $person->id }}" id="person_{{ $person->id }}">
                                <label class="form-check-label d-flex align-items-center cursor-pointer" for="person_{{ $person->id }}">
                                    <div class="avatar-item me-2" style="width: 24px; height: 24px; font-size: 0.6rem; margin-left: 0;">
                                        {{ strtoupper(substr($person->name, 0, 1)) }}
                                    </div>
                                    <span>{{ $person->name }}</span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-check form-switch mt-3">
                        <input class="form-check-input" type="checkbox" name="status" value="1" id="statusSwitch">
                        <label class="form-check-label" for="statusSwitch">Marcar como concluída</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100">Criar tarefa</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>