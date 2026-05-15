import 'package:flutter/foundation.dart';
import '../models/task_models.dart';
import '../services/task_service.dart';
import '../services/api_service.dart';

enum FreelancerLoadState { initial, loading, loaded, error }

class FreelancerProvider extends ChangeNotifier {
  final TaskService _svc;

  FreelancerLoadState _state = FreelancerLoadState.initial;
  String?             _error;
  String?             _freelancerId;

  List<AvailableTask>       _availableTasks = [];
  List<FreelancerApplication> _applications = [];
  List<FreelancerWorkItem>  _works    = [];
  List<EarningTransaction>  _earnings = [];
  String _searchQuery = '';

  FreelancerProvider({TaskService? svc}) : _svc = svc ?? const TaskService();

  // ── Getters ────────────────────────────────────────────────────────────────
  FreelancerLoadState get state    => _state;
  bool                get isLoading => _state == FreelancerLoadState.loading;
  String?             get error    => _error;

  List<AvailableTask> get availableTasks {
    if (_searchQuery.isEmpty) return List.from(_availableTasks);
    final q = _searchQuery.toLowerCase();
    return _availableTasks.where((t) =>
        t.title.toLowerCase().contains(q) ||
        t.category.toLowerCase().contains(q)).toList();
  }

  List<FreelancerApplication> get applications => List.from(_applications);

  List<FreelancerWorkItem> get activeWorks =>
      _works.where((w) => w.status != WorkStatus.completed).toList();

  List<FreelancerWorkItem> get completedWorks =>
      _works.where((w) => w.status == WorkStatus.completed).toList();

  List<EarningTransaction> get earnings => List.from(_earnings);

  int get totalEarnings => _earnings
      .where((e) => e.status == PaymentStatus.verified)
      .fold(0, (s, e) => s + e.amount);

  int get pendingEarnings => _earnings
      .where((e) => e.status == PaymentStatus.pending)
      .fold(0, (s, e) => s + e.amount);

  int get activeWorksCount =>
      _works.where((w) => w.status == WorkStatus.inProgress).length;

  int get pendingApplicationsCount =>
      _applications.where((a) => a.status == OfferStatus.pending).length;

  String get searchQuery => _searchQuery;

  // ── Load ───────────────────────────────────────────────────────────────────
  Future<void> loadData({String? freelancerId}) async {
    if (_state == FreelancerLoadState.loaded &&
        _freelancerId == freelancerId) return;
    await _fetchAll(freelancerId: freelancerId);
  }

  Future<void> refresh({String? freelancerId}) =>
      _fetchAll(freelancerId: freelancerId ?? _freelancerId);

  Future<void> _fetchAll({String? freelancerId}) async {
    _state        = FreelancerLoadState.loading;
    _freelancerId = freelancerId;
    _error        = null;
    notifyListeners();

    try {
      final results = await Future.wait([
        _svc.getAvailableTasks(),
        if (freelancerId != null) _svc.getFreelancerApplications(freelancerId)
        else Future.value(<FreelancerApplication>[]),
        if (freelancerId != null) _svc.getFreelancerWorks(freelancerId)
        else Future.value(<FreelancerWorkItem>[]),
        if (freelancerId != null) _svc.getEarningTransactions(freelancerId)
        else Future.value(<EarningTransaction>[]),
      ]);

      _availableTasks = results[0] as List<AvailableTask>;
      _applications   = results[1] as List<FreelancerApplication>;
      _works          = results[2] as List<FreelancerWorkItem>;
      _earnings       = results[3] as List<EarningTransaction>;
      _state          = FreelancerLoadState.loaded;
    } on ApiException catch (e) {
      _error = e.message;
      _state = FreelancerLoadState.error;
    } catch (e) {
      _error = 'Gagal memuat data.';
      _state = FreelancerLoadState.error;
    }
    notifyListeners();
  }

  // ── Search ─────────────────────────────────────────────────────────────────
  void setSearch(String query) {
    _searchQuery = query;
    notifyListeners();
  }

  void clearSearch() {
    _searchQuery = '';
    notifyListeners();
  }

  // ── Submit offer (Freelancer kirim penawaran) ──────────────────────────────
  Future<bool> submitApplication({
    required String taskId,
    required String taskTitle,
    required String category,
    required int offeredBudget,
    required int durationDays,
    required String coverLetter,
  }) async {
    try {
      await _svc.submitOffer(
        taskId:       taskId,
        price:        offeredBudget,
        durationDays: durationDays,
        coverLetter:  coverLetter,
      );

      // Tambahkan ke list lokal sementara
      _applications = [
        FreelancerApplication(
          id:               'temp-${DateTime.now().millisecondsSinceEpoch}',
          taskId:           taskId,
          taskTitle:        taskTitle,
          category:         category,
          offeredBudget:    offeredBudget,
          proposedDeadline: '$durationDays hari',
          note:             coverLetter,
          status:           OfferStatus.pending,
          updatedAtLabel:   'Baru saja',
        ),
        ..._applications,
      ];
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
    _state          = FreelancerLoadState.initial;
    _freelancerId   = null;
    _availableTasks = [];
    _applications   = [];
    _works          = [];
    _earnings       = [];
    _searchQuery    = '';
    _error          = null;
    notifyListeners();
  }
}
