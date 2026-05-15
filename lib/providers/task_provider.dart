import 'package:flutter/foundation.dart';
import '../models/task_models.dart';
import '../services/task_service.dart';
import '../services/api_service.dart';

enum TaskLoadState { initial, loading, loaded, error }

class TaskProvider extends ChangeNotifier {
  final TaskService _svc;

  TaskLoadState _state   = TaskLoadState.initial;
  String?       _error;
  List<ClientTask>   _clientTasks    = [];
  List<AvailableTask> _availableTasks = [];
  TaskStatus?  _filterStatus;
  String       _searchQuery = '';

  TaskProvider({TaskService? svc}) : _svc = svc ?? const TaskService();

  // ── Getters ────────────────────────────────────────────────────────────────
  TaskLoadState get state    => _state;
  bool          get isLoading => _state == TaskLoadState.loading;
  String?       get error    => _error;

  List<ClientTask> get clientTasks {
    var tasks = List<ClientTask>.from(_clientTasks);
    if (_filterStatus != null) {
      tasks = tasks.where((t) => t.status == _filterStatus).toList();
    }
    if (_searchQuery.isNotEmpty) {
      final q = _searchQuery.toLowerCase();
      tasks = tasks.where((t) =>
          t.title.toLowerCase().contains(q) ||
          t.category.toLowerCase().contains(q)).toList();
    }
    return tasks;
  }

  List<AvailableTask> get availableTasks {
    if (_searchQuery.isEmpty) return List.from(_availableTasks);
    final q = _searchQuery.toLowerCase();
    return _availableTasks.where((t) =>
        t.title.toLowerCase().contains(q) ||
        t.category.toLowerCase().contains(q) ||
        t.location.toLowerCase().contains(q)).toList();
  }

  TaskStatus? get filterStatus => _filterStatus;
  String      get searchQuery  => _searchQuery;

  int get activeCount    => _clientTasks.where((t) => t.status == TaskStatus.onProgress).length;
  int get pendingCount   => _clientTasks.where((t) => t.status == TaskStatus.open || t.status == TaskStatus.negotiation).length;
  int get completedCount => _clientTasks.where((t) => t.status == TaskStatus.completed).length;

  // ── Load ───────────────────────────────────────────────────────────────────
  Future<void> loadTasks() async {
    if (_state == TaskLoadState.loaded) return;
    await _fetchAll();
  }

  Future<void> refresh() => _fetchAll();

  Future<void> _fetchAll() async {
    _state = TaskLoadState.loading;
    _error = null;
    notifyListeners();
    try {
      final results = await Future.wait([
        _svc.getClientTasks(),
        _svc.getAvailableTasks(),
      ]);
      _clientTasks    = results[0] as List<ClientTask>;
      _availableTasks = results[1] as List<AvailableTask>;
      _state = TaskLoadState.loaded;
    } on ApiException catch (e) {
      _error = e.message;
      _state = TaskLoadState.error;
    } catch (e) {
      _error = 'Gagal memuat data proyek.';
      _state = TaskLoadState.error;
    }
    notifyListeners();
  }

  // ── Filters ────────────────────────────────────────────────────────────────
  void setFilter(TaskStatus? status) {
    _filterStatus = status;
    notifyListeners();
  }

  void setSearch(String query) {
    _searchQuery = query;
    notifyListeners();
  }

  void clearSearch() {
    _searchQuery = '';
    notifyListeners();
  }

  // ── Mutations (semua call ke API, lalu refresh lokal) ─────────────────────

  Future<bool> createTask({
    required String title,
    required String category,
    required String description,
    int? budgetMin,
    int? budgetMax,
    String? deadline,
    List<String>? requiredSkills,
  }) async {
    try {
      final newTask = await _svc.createTask(
        title:          title,
        category:       category,
        description:    description,
        budgetMin:      budgetMin,
        budgetMax:      budgetMax,
        deadline:       deadline,
        requiredSkills: requiredSkills,
      );
      _clientTasks = [newTask, ..._clientTasks];
      notifyListeners();
      return true;
    } on ApiException catch (e) {
      _error = e.message;
      notifyListeners();
      return false;
    }
  }

  Future<bool> deleteTask(String taskId) async {
    try {
      await _svc.deleteTask(taskId);
      _clientTasks.removeWhere((t) => t.id == taskId);
      notifyListeners();
      return true;
    } on ApiException catch (e) {
      _error = e.message;
      notifyListeners();
      return false;
    }
  }

  Future<bool> acceptOffer(String taskId, String offerId) async {
    try {
      await _svc.acceptOffer(taskId, offerId);
      // Reload task dari API supaya data terbaru
      final updated = await _svc.getTaskById(taskId);
      final idx = _clientTasks.indexWhere((t) => t.id == taskId);
      if (idx != -1) _clientTasks[idx] = updated;
      notifyListeners();
      return true;
    } on ApiException catch (e) {
      _error = e.message;
      notifyListeners();
      return false;
    }
  }

  Future<bool> rejectOffer(String taskId, String offerId) async {
    try {
      await _svc.rejectOffer(taskId, offerId);
      final updated = await _svc.getTaskById(taskId);
      final idx = _clientTasks.indexWhere((t) => t.id == taskId);
      if (idx != -1) _clientTasks[idx] = updated;
      notifyListeners();
      return true;
    } on ApiException catch (e) {
      _error = e.message;
      notifyListeners();
      return false;
    }
  }

  void clearError() {
    _error = null;
    notifyListeners();
  }

  // ── Reset on logout ────────────────────────────────────────────────────────
  void reset() {
    _state          = TaskLoadState.initial;
    _clientTasks    = [];
    _availableTasks = [];
    _filterStatus   = null;
    _searchQuery    = '';
    _error          = null;
    notifyListeners();
  }
}
