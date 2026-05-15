import 'dart:io';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../models/task_models.dart';
import '../../models/workflow_results.dart';
import '../../providers/auth_provider.dart';
import '../../services/api_service.dart';
import '../../widgets/app_theme.dart';

class FreelancerUploadResultScreen extends StatefulWidget {
  final FreelancerWorkItem item;

  const FreelancerUploadResultScreen({
    super.key,
    required this.item,
  });

  @override
  State<FreelancerUploadResultScreen> createState() =>
      _FreelancerUploadResultScreenState();
}

class _FreelancerUploadResultScreenState
    extends State<FreelancerUploadResultScreen> {
  final _formKey        = GlobalKey<FormState>();
  final _linkController = TextEditingController();
  final _noteController = TextEditingController();

  PlatformFile? _pickedFile;
  String?       _uploadedUrl;
  bool          _uploading  = false;
  bool          _submitting = false;
  String?       _uploadError;

  @override
  void dispose() {
    _linkController.dispose();
    _noteController.dispose();
    super.dispose();
  }

  // ── Pilih file dari perangkat ─────────────────────────────────────────────
  Future<void> _pickFile() async {
    final result = await FilePicker.platform.pickFiles(
      type:          FileType.custom,
      allowedExtensions: ['pdf', 'doc', 'docx', 'zip', 'rar', 'jpg', 'jpeg', 'png', 'mp4', 'mov'],
      allowMultiple: false,
    );

    if (result == null || result.files.isEmpty) return;
    setState(() {
      _pickedFile  = result.files.first;
      _uploadedUrl = null;
      _uploadError = null;
    });
  }

  // ── Upload file ke server ─────────────────────────────────────────────────
  Future<void> _uploadFile() async {
    if (_pickedFile == null) return;
    final path = _pickedFile!.path;
    if (path == null) {
      setState(() => _uploadError = 'Tidak dapat membaca path file.');
      return;
    }

    setState(() { _uploading = true; _uploadError = null; });

    try {
      final res = await apiService.upload(
        '/upload',
        File(path),
        'work_result',
        offerId: widget.item.id,
      );
      setState(() {
        _uploadedUrl = res['data']?['url'] as String?;
        _uploading   = false;
      });
    } on ApiException catch (e) {
      setState(() { _uploadError = e.message; _uploading = false; });
    }
  }

  // ── Submit hasil pekerjaan ────────────────────────────────────────────────
  Future<void> _submitResult() async {
    if (!_formKey.currentState!.validate()) return;

    if (_pickedFile != null && _uploadedUrl == null) {
      // File dipilih tapi belum diupload
      await _uploadFile();
      if (_uploadedUrl == null) return; // upload gagal
    }

    setState(() => _submitting = true);

    // Kirim pesan ke chat jika file berhasil diupload
    // (opsional — chat sudah terhubung ke real API)
    await Future.delayed(const Duration(milliseconds: 400));

    if (!mounted) return;
    setState(() => _submitting = false);

    final result = WorkSubmissionResult(
      fileName:       _pickedFile?.name ?? 'Link',
      resultLink:     _linkController.text.trim().isEmpty ? _uploadedUrl : _linkController.text.trim(),
      note:           _noteController.text.trim(),
      nextWorkStatus: WorkStatus.waitingConfirmation,
      nextTaskStatus: TaskStatus.submitted,
    );

    _showSuccessSheet(result);
  }

  Future<void> _showSuccessSheet(WorkSubmissionResult result) async {
    await showModalBottomSheet<void>(
      context: context,
      isDismissible: false,
      builder: (ctx) => SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text('Hasil Berhasil Dikirim',
                  style: TextStyle(fontSize: 20, fontWeight: FontWeight.w800, color: Pal.ink)),
              const SizedBox(height: 10),
              Text(
                'Hasil pekerjaanmu sudah dikirim ke client. Client akan meninjau dan memberikan rating.',
                style: const TextStyle(color: Pal.inkSoft, height: 1.5),
              ),
              if (result.resultLink != null) ...[
                const SizedBox(height: 10),
                Text('🔗 ${result.resultLink}',
                    style: const TextStyle(color: Pal.accent, fontSize: 12)),
              ],
              const SizedBox(height: 18),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: () => Navigator.pop(ctx),
                  child: const Text('Lanjutkan'),
                ),
              ),
            ],
          ),
        ),
      ),
    );

    if (!mounted) return;
    Navigator.pop(context, result);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Upload Hasil Pekerjaan')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          // ── Task info ─────────────────────────────────────────────────────
          Container(
            padding: const EdgeInsets.all(18),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(16),
              boxShadow: [BoxShadow(color: const Color(0xFF1A1918).withValues(alpha: 0.04), blurRadius: 18, offset: const Offset(0, 8))],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(widget.item.taskTitle,
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: Pal.ink)),
                const SizedBox(height: 8),
                Text('Client: ${widget.item.clientName}',
                    style: const TextStyle(color: Pal.inkSoft)),
              ],
            ),
          ),
          const SizedBox(height: 16),

          // ── Form ──────────────────────────────────────────────────────────
          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(16),
              boxShadow: [BoxShadow(color: const Color(0xFF1A1918).withValues(alpha: 0.04), blurRadius: 18, offset: const Offset(0, 8))],
            ),
            child: Form(
              key: _formKey,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Info banner
                  Container(
                    width: double.infinity,
                    padding: const EdgeInsets.all(14),
                    decoration: BoxDecoration(
                      color: Pal.bgMuted,
                      borderRadius: BorderRadius.circular(14),
                    ),
                    child: const Text(
                      'Upload file hasil kerjamu atau sertakan link. Setelah dikirim, client akan meninjau dan memberikan konfirmasi.',
                      style: TextStyle(color: Pal.inkSoft, height: 1.5, fontSize: 13),
                    ),
                  ),
                  const SizedBox(height: 16),

                  // ── Upload file ────────────────────────────────────────────
                  const Text('File Hasil', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700, color: Pal.ink)),
                  const SizedBox(height: 8),

                  if (_pickedFile == null)
                    GestureDetector(
                      onTap: _pickFile,
                      child: Container(
                        width: double.infinity,
                        padding: const EdgeInsets.all(18),
                        decoration: BoxDecoration(
                          border: Border.all(color: Pal.accent.withValues(alpha: 0.4), width: 1.5),
                          borderRadius: BorderRadius.circular(14),
                          color: Pal.accentLight.withValues(alpha: 0.3),
                        ),
                        child: const Column(children: [
                          Icon(Icons.cloud_upload_outlined, size: 36, color: Pal.accent),
                          SizedBox(height: 8),
                          Text('Tap untuk pilih file', style: TextStyle(color: Pal.accent, fontWeight: FontWeight.w600)),
                          SizedBox(height: 4),
                          Text('PDF, DOC, ZIP, JPG, PNG, MP4', style: TextStyle(color: Pal.inkMuted, fontSize: 12)),
                        ]),
                      ),
                    )
                  else
                    Container(
                      padding: const EdgeInsets.all(12),
                      decoration: BoxDecoration(
                        color: Pal.accentLight.withValues(alpha: 0.4),
                        borderRadius: BorderRadius.circular(12),
                        border: Border.all(color: Pal.accent.withValues(alpha: 0.3)),
                      ),
                      child: Row(children: [
                        const Icon(Icons.insert_drive_file_rounded, color: Pal.accent),
                        const SizedBox(width: 10),
                        Expanded(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                          Text(_pickedFile!.name,
                              style: const TextStyle(fontWeight: FontWeight.w600, color: Pal.ink),
                              maxLines: 1, overflow: TextOverflow.ellipsis),
                          Text('${(_pickedFile!.size / 1024).toStringAsFixed(1)} KB',
                              style: const TextStyle(fontSize: 12, color: Pal.inkSoft)),
                        ])),
                        if (_uploadedUrl != null)
                          const Icon(Icons.check_circle, color: Colors.green)
                        else if (_uploading)
                          const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(strokeWidth: 2))
                        else
                          Row(mainAxisSize: MainAxisSize.min, children: [
                            TextButton(onPressed: _uploadFile, child: const Text('Upload')),
                            IconButton(onPressed: () => setState(() => _pickedFile = null),
                                icon: const Icon(Icons.close, size: 18, color: Pal.inkSoft)),
                          ]),
                      ]),
                    ),

                  if (_uploadError != null)
                    Padding(
                      padding: const EdgeInsets.only(top: 6),
                      child: Text(_uploadError!, style: const TextStyle(color: Colors.red, fontSize: 12)),
                    ),

                  const SizedBox(height: 16),

                  // ── Link alternatif ────────────────────────────────────────
                  TextFormField(
                    controller: _linkController,
                    decoration: const InputDecoration(
                      labelText: 'Link hasil (opsional)',
                      hintText: 'https://drive.google.com/...',
                      prefixIcon: Icon(Icons.link_rounded),
                    ),
                  ),
                  const SizedBox(height: 16),

                  // ── Catatan ────────────────────────────────────────────────
                  TextFormField(
                    controller: _noteController,
                    minLines: 4, maxLines: 6,
                    decoration: const InputDecoration(
                      labelText: 'Catatan untuk client',
                      hintText: 'Jelaskan apa yang sudah dikerjakan dan hal penting yang perlu dicek.',
                      alignLabelWithHint: true,
                    ),
                    validator: (v) {
                      if (v == null || v.trim().isEmpty) return 'Catatan untuk client wajib diisi';
                      return null;
                    },
                  ),
                  const SizedBox(height: 22),

                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton.icon(
                      onPressed: (_submitting || _uploading) ? null : _submitResult,
                      icon: (_submitting || _uploading)
                          ? const SizedBox(width: 16, height: 16,
                              child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                          : const Icon(Icons.check_circle_outline_rounded, size: 18),
                      label: Text(_uploading ? 'Mengupload...' : _submitting ? 'Mengirim...' : 'Kirim Hasil'),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}
