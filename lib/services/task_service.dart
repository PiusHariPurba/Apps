import '../models/task_models.dart';
import 'api_service.dart';

/// Menggantikan MockTaskService sepenuhnya.
/// Semua method mengembalikan data real dari Laravel API.
class TaskService {
  const TaskService();

  // ── Kategori (tetap lokal, tidak butuh API) ───────────────────────────────
  List<HelperCategory> getClientCategories() => const [
        HelperCategory(title: 'Desain Grafis', subtitle: 'Poster, feed, branding'),
        HelperCategory(title: 'Programming',   subtitle: 'Web, mobile, bug fixing'),
        HelperCategory(title: 'Translate',     subtitle: 'EN-ID dan sebaliknya'),
        HelperCategory(title: 'Data Entry',    subtitle: 'Input, olah, rapikan data'),
        HelperCategory(title: 'Akademik',      subtitle: 'Presentasi, rangkuman, riset'),
        HelperCategory(title: 'Editing Video', subtitle: 'Short video dan reels'),
      ];

  // ── Tasks milik client yang sedang login ──────────────────────────────────
  Future<List<ClientTask>> getClientTasks({String? status}) async {
    final query = <String, String>{'per_page': '50'};
    if (status != null) query['status'] = status;

    final res  = await apiService.get('/tasks', query: query);
    final list = (res['data']?['data'] as List<dynamic>?) ?? [];
    return list
        .map((j) => ClientTask.fromApiJson(j as Map<String, dynamic>))
        .toList();
  }

  // ── Semua task terbuka (untuk freelancer browsing) ────────────────────────
  Future<List<AvailableTask>> getAvailableTasks({
    String? search,
    String? category,
    int page = 1,
  }) async {
    final query = <String, String>{
      'status':   'open',
      'per_page': '20',
      'page':     page.toString(),
    };
    if (search != null   && search.isNotEmpty)   query['search']   = search;
    if (category != null && category.isNotEmpty) query['category'] = category;

    final res  = await apiService.get('/tasks', query: query);
    final list = (res['data']?['data'] as List<dynamic>?) ?? [];
    return list
        .map((j) => AvailableTask.fromApiJson(j as Map<String, dynamic>))
        .toList();
  }

  // ── Detail satu task ──────────────────────────────────────────────────────
  Future<ClientTask> getTaskById(String id) async {
    final res = await apiService.get('/tasks/$id');
    return ClientTask.fromApiJson(res['data'] as Map<String, dynamic>);
  }

  // ── Buat task baru (client) ───────────────────────────────────────────────
  Future<ClientTask> createTask({
    required String title,
    required String category,
    required String description,
    int? budgetMin,
    int? budgetMax,
    String? deadline,
    List<String>? requiredSkills,
  }) async {
    final res = await apiService.post('/tasks', {
      'title':           title,
      'category':        category,
      'description':     description,
      if (budgetMin != null)       'budget_min':       budgetMin,
      if (budgetMax != null)       'budget_max':       budgetMax,
      if (deadline != null)        'deadline':         deadline,
      if (requiredSkills != null)  'required_skills':  requiredSkills,
    });
    return ClientTask.fromApiJson(res['data'] as Map<String, dynamic>);
  }

  // ── Update task (client) ──────────────────────────────────────────────────
  Future<ClientTask> updateTask(
    String taskId,
    Map<String, dynamic> fields,
  ) async {
    final res = await apiService.put('/tasks/$taskId', fields);
    return ClientTask.fromApiJson(res['data'] as Map<String, dynamic>);
  }

  // ── Hapus task (client) ───────────────────────────────────────────────────
  Future<void> deleteTask(String taskId) async {
    await apiService.delete('/tasks/$taskId');
  }

  // ── Penawaran masuk untuk sebuah task (client) ────────────────────────────
  Future<List<VolunteerOffer>> getOffersForTask(String taskId) async {
    final res  = await apiService.get('/tasks/$taskId/offers');
    final list = (res['data'] as List<dynamic>?) ?? [];
    return list
        .map((j) => VolunteerOffer.fromApiJson(j as Map<String, dynamic>))
        .toList();
  }

  // ── Terima penawaran (client) ─────────────────────────────────────────────
  Future<void> acceptOffer(String taskId, String offerId) async {
    await apiService.put('/tasks/$taskId/offers/$offerId/accept', {});
  }

  // ── Tolak penawaran (client) ──────────────────────────────────────────────
  Future<void> rejectOffer(String taskId, String offerId) async {
    await apiService.put('/tasks/$taskId/offers/$offerId/reject', {});
  }

  // ── Kirim penawaran (freelancer) ──────────────────────────────────────────
  Future<void> submitOffer({
    required String taskId,
    required int price,
    required int durationDays,
    required String coverLetter,
  }) async {
    await apiService.post('/tasks/$taskId/offers', {
      'price':        price,
      'duration_days': durationDays,
      'cover_letter': coverLetter,
    });
  }

  // ── Aplikasi / penawaran yang sudah dikirim freelancer ────────────────────
  // (Diambil dari semua task yang di-apply — tidak ada endpoint khusus, 
  //  jadi kita ambil dari task detail yang sudah difilter)
  Future<List<FreelancerApplication>> getFreelancerApplications(
      String freelancerId) async {
    // Ambil semua task lalu filter offers milik freelancer ini
    final res  = await apiService.get('/tasks', query: {'per_page': '50'});
    final list = (res['data']?['data'] as List<dynamic>?) ?? [];

    final applications = <FreelancerApplication>[];
    for (final json in list) {
      final taskMap = json as Map<String, dynamic>;
      final offers  = (taskMap['offers'] as List<dynamic>?) ?? [];
      for (final o in offers) {
        final offerMap = o as Map<String, dynamic>;
        if (offerMap['freelancer_id'].toString() == freelancerId) {
          applications.add(FreelancerApplication.fromApiJson(
            {...offerMap, 'task': taskMap},
          ));
        }
      }
    }
    return applications;
  }

  // ── Pekerjaan aktif freelancer (offer yg accepted) ────────────────────────
  Future<List<FreelancerWorkItem>> getFreelancerWorks(
      String freelancerId) async {
    final apps = await getFreelancerApplications(freelancerId);
    return apps
        .where((a) => a.status == OfferStatus.accepted)
        .map((a) => FreelancerWorkItem(
              id:            a.id,
              taskId:        a.taskId,
              taskTitle:     a.taskTitle,
              clientName:    'Client',
              deadlineLabel: '-',
              agreedBudget:  a.offeredBudget,
              progress:      0,
              status:        WorkStatus.inProgress,
              nextStep:      'Lanjutkan pengerjaan.',
            ))
        .toList();
  }

  // ── Freelancer direkomendasikan ───────────────────────────────────────────
  Future<List<RecommendedFreelancer>> getRecommendedFreelancers() async {
    final res  = await apiService.get('/freelancers',
        query: {'sort': 'rating', 'per_page': '6'});
    final list = (res['data']?['data'] as List<dynamic>?) ?? [];
    return list
        .map((j) =>
            RecommendedFreelancer.fromApiJson(j as Map<String, dynamic>))
        .toList();
  }

  // ── Riwayat pendapatan freelancer ─────────────────────────────────────────
  Future<List<EarningTransaction>> getEarningTransactions(
      String freelancerId) async {
    final apps = await getFreelancerApplications(freelancerId);
    return apps
        .where((a) => a.status == OfferStatus.accepted)
        .map((a) => EarningTransaction(
              id:        a.id,
              title:     a.taskTitle,
              amount:    a.offeredBudget,
              status:    PaymentStatus.pending,
              dateLabel: a.updatedAtLabel,
            ))
        .toList();
  }
}
