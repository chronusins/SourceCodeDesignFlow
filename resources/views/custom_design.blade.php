<x-main-layout>
    <div class="py-16 px-4">
        <div class="max-w-3xl mx-auto">

            <!-- Header -->
            <div class="text-center mb-12">
                <div class="inline-block mb-4 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest"
                     style="background: rgba(124,58,237,0.2); border: 1px solid rgba(139,92,246,0.4); color: #c4b5fd;">
                    ✦ Custom Design Request
                </div>
                <h1 class="text-4xl md:text-5xl font-black uppercase tracking-tight text-white mb-4">
                    Ceritakan <span style="color:#8b5cf6">Proyekmu</span>
                </h1>
                <p class="text-purple-300 text-lg font-medium max-w-xl mx-auto">
                    Isi brief di bawah ini, lalu kami sambungkan langsung ke desainer via WhatsApp untuk diskusi lebih lanjut.
                </p>

                <!-- Flow Steps -->
                <div class="flex items-center justify-center gap-2 mt-8 flex-wrap">
                    @foreach(['Isi Brief', 'Submit', 'WhatsApp', 'Diskusi'] as $step)
                        <div class="flex items-center gap-2">
                            <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider"
                                 style="background: rgba(124,58,237,0.25); border: 1px solid rgba(139,92,246,0.4); color: #c4b5fd;">
                                <span class="w-4 h-4 rounded-full flex items-center justify-center text-[10px] font-black text-white"
                                      style="background: #7c3aed;">{{ $loop->index + 1 }}</span>
                                {{ $step }}
                            </div>
                            @if (!$loop->last)
                                <svg class="w-3 h-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Form Card -->
            <form action="{{ route('custom-design.submit') }}" method="POST" enctype="multipart/form-data"
                  class="rounded-3xl overflow-hidden shadow-2xl"
                  style="background: rgba(45,27,105,0.45); backdrop-filter: blur(20px); border: 1px solid rgba(139,92,246,0.35);">
                @csrf

                <!-- Section: Info Klien -->
                <div class="p-8 pb-0">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-lg font-black text-white"
                             style="background: linear-gradient(135deg,#7c3aed,#6d28d9);">1</div>
                        <h2 class="text-lg font-black uppercase tracking-wider text-white">Informasi Klien</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Nama -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-purple-300 mb-2">Nama Lengkap <span class="text-red-400">*</span></label>
                            <input type="text" name="full_name" value="{{ old('full_name', Auth::user()?->name) }}"
                                   placeholder="Nama lengkap kamu"
                                   class="w-full px-4 py-3 rounded-xl text-white text-sm font-medium placeholder-purple-600 focus:outline-none transition"
                                   style="background: rgba(30,0,64,0.6); border: 1px solid rgba(139,92,246,0.3);"
                                   onfocus="this.style.borderColor='rgba(139,92,246,0.7)'; this.style.boxShadow='0 0 20px rgba(124,58,237,0.25)'"
                                   onblur="this.style.borderColor='rgba(139,92,246,0.3)'; this.style.boxShadow='none'"
                                   required>
                            @error('full_name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-purple-300 mb-2">Email <span class="text-red-400">*</span></label>
                            <input type="email" name="email" value="{{ old('email', Auth::user()?->email) }}"
                                   placeholder="email@kamu.com"
                                   class="w-full px-4 py-3 rounded-xl text-white text-sm font-medium placeholder-purple-600 focus:outline-none transition"
                                   style="background: rgba(30,0,64,0.6); border: 1px solid rgba(139,92,246,0.3);"
                                   onfocus="this.style.borderColor='rgba(139,92,246,0.7)'; this.style.boxShadow='0 0 20px rgba(124,58,237,0.25)'"
                                   onblur="this.style.borderColor='rgba(139,92,246,0.3)'; this.style.boxShadow='none'"
                                   required>
                            @error('email') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>

                        <!-- WhatsApp -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-widest text-purple-300 mb-2">Nomor WhatsApp <span class="text-red-400">*</span></label>
                            <input type="text" name="whatsapp" value="{{ old('whatsapp') }}"
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full px-4 py-3 rounded-xl text-white text-sm font-medium placeholder-purple-600 focus:outline-none transition"
                                   style="background: rgba(30,0,64,0.6); border: 1px solid rgba(139,92,246,0.3);"
                                   onfocus="this.style.borderColor='rgba(139,92,246,0.7)'; this.style.boxShadow='0 0 20px rgba(124,58,237,0.25)'"
                                   onblur="this.style.borderColor='rgba(139,92,246,0.3)'; this.style.boxShadow='none'"
                                   required>
                            @error('whatsapp') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="mx-8 my-8 h-px" style="background: rgba(139,92,246,0.2);"></div>

                <!-- Section: Info Proyek -->
                <div class="px-8 pb-0">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-lg font-black text-white"
                             style="background: linear-gradient(135deg,#7c3aed,#6d28d9);">2</div>
                        <h2 class="text-lg font-black uppercase tracking-wider text-white">Informasi Proyek</h2>
                    </div>

                    <div class="space-y-5">
                        <!-- Nama Project -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-purple-300 mb-2">Nama Project <span class="text-red-400">*</span></label>
                            <input type="text" name="project_name" value="{{ old('project_name') }}"
                                   placeholder="Contoh: Coffee Shop Branding, Discord Community Design"
                                   class="w-full px-4 py-3 rounded-xl text-white text-sm font-medium placeholder-purple-600 focus:outline-none transition"
                                   style="background: rgba(30,0,64,0.6); border: 1px solid rgba(139,92,246,0.3);"
                                   onfocus="this.style.borderColor='rgba(139,92,246,0.7)'; this.style.boxShadow='0 0 20px rgba(124,58,237,0.25)'"
                                   onblur="this.style.borderColor='rgba(139,92,246,0.3)'; this.style.boxShadow='none'"
                                   required>
                            @error('project_name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>

                        <!-- Jenis Desain -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-purple-300 mb-2">Jenis Desain <span class="text-red-400">*</span></label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2" id="design-type-group">
                                @foreach(['Branding Kit','Packaging Design','Merchandise Design','Social Media Design','Website Design','Mobile App Design','Streaming Assets','Lainnya'] as $type)
                                <label class="design-type-option relative cursor-pointer select-none">
                                    <input type="radio" name="design_type" value="{{ $type }}"
                                           class="sr-only peer"
                                           {{ old('design_type') == $type ? 'checked' : '' }}
                                           required>
                                    <div class="text-center text-xs font-bold uppercase tracking-tight py-3 px-2 rounded-xl transition peer-checked:text-white"
                                         style="background: rgba(30,0,64,0.6); border: 1px solid rgba(139,92,246,0.25); color: #c4b5fd;"
                                         onmouseover="this.style.borderColor='rgba(139,92,246,0.6)'"
                                         onmouseout="if(!this.closest('label').querySelector('input').checked){this.style.borderColor='rgba(139,92,246,0.25)'}">
                                        {{ $type }}
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            @error('design_type') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>

                        <!-- Deskripsi Brief -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-purple-300 mb-2">Deskripsi Brief <span class="text-red-400">*</span></label>
                            <textarea name="description" rows="4"
                                      placeholder="Contoh: Saya membutuhkan desain branding untuk coffee shop modern dengan target mahasiswa dan pekerja kantoran..."
                                      class="w-full px-4 py-3 rounded-xl text-white text-sm font-medium placeholder-purple-600 focus:outline-none transition resize-none"
                                      style="background: rgba(30,0,64,0.6); border: 1px solid rgba(139,92,246,0.3);"
                                      onfocus="this.style.borderColor='rgba(139,92,246,0.7)'; this.style.boxShadow='0 0 20px rgba(124,58,237,0.25)'"
                                      onblur="this.style.borderColor='rgba(139,92,246,0.3)'; this.style.boxShadow='none'"
                                      maxlength="2000"
                                      required>{{ old('description') }}</textarea>
                            @error('description') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>

                        <!-- Target Audiens -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-purple-300 mb-2">Target Audiens <span class="text-red-400">*</span></label>
                            <div class="flex flex-wrap gap-2">
                                @foreach(['Mahasiswa','UMKM','Content Creator','Gamers','Perusahaan'] as $audience)
                                <label class="cursor-pointer select-none">
                                    <input type="radio" name="target_audience" value="{{ $audience }}"
                                           class="sr-only peer"
                                           {{ old('target_audience') == $audience ? 'checked' : '' }}
                                           required>
                                    <span class="inline-block px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition cursor-pointer"
                                          style="background: rgba(30,0,64,0.6); border: 1px solid rgba(139,92,246,0.25); color: #c4b5fd;">
                                        {{ $audience }}
                                    </span>
                                </label>
                                @endforeach
                            </div>
                            @error('target_audience') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="mx-8 my-8 h-px" style="background: rgba(139,92,246,0.2);"></div>

                <!-- Section: Referensi -->
                <div class="px-8 pb-0">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-lg font-black text-white"
                             style="background: linear-gradient(135deg,#7c3aed,#6d28d9);">3</div>
                        <h2 class="text-lg font-black uppercase tracking-wider text-white">Referensi Desain</h2>
                        <span class="text-xs text-purple-400 font-semibold">(Opsional)</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- File Upload -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-purple-300 mb-2">Upload File</label>
                            <label class="block w-full cursor-pointer rounded-xl p-5 text-center transition"
                                   style="background: rgba(30,0,64,0.5); border: 2px dashed rgba(139,92,246,0.35);"
                                   id="file-drop-zone"
                                   ondragover="event.preventDefault(); this.style.borderColor='rgba(139,92,246,0.7)'"
                                   ondragleave="this.style.borderColor='rgba(139,92,246,0.35)'"
                                   ondrop="event.preventDefault(); document.getElementById('ref-files').files=event.dataTransfer.files; updateFileLabel()">
                                <div class="text-3xl mb-2">📎</div>
                                <p class="text-purple-300 text-sm font-semibold" id="file-label">Drag & drop atau klik untuk upload</p>
                                <p class="text-purple-500 text-xs mt-1">JPG, PNG, PDF — Max 5MB per file</p>
                                <input type="file" id="ref-files" name="reference_files[]" accept=".jpg,.jpeg,.png,.pdf"
                                       multiple class="sr-only" onchange="updateFileLabel()">
                            </label>
                            @error('reference_files') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                            @error('reference_files.*') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>

                        <!-- Link Referensi -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-purple-300 mb-2">Link Referensi</label>
                            <input type="text" name="reference_link" value="{{ old('reference_link') }}"
                                   placeholder="Pinterest / Behance / Dribbble URL"
                                   class="w-full px-4 py-3 rounded-xl text-white text-sm font-medium placeholder-purple-600 focus:outline-none transition mb-3"
                                   style="background: rgba(30,0,64,0.6); border: 1px solid rgba(139,92,246,0.3);"
                                   onfocus="this.style.borderColor='rgba(139,92,246,0.7)'; this.style.boxShadow='0 0 20px rgba(124,58,237,0.25)'"
                                   onblur="this.style.borderColor='rgba(139,92,246,0.3)'; this.style.boxShadow='none'">
                            @error('reference_link') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror

                            <!-- Quick links -->
                            <div class="flex flex-wrap gap-2">
                                @foreach([['🎨 Pinterest','https://pinterest.com'],['💼 Behance','https://behance.net'],['✏️ Dribbble','https://dribbble.com']] as $link)
                                <a href="{{ $link[1] }}" target="_blank"
                                   class="text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded-full transition"
                                   style="background: rgba(139,92,246,0.15); border: 1px solid rgba(139,92,246,0.3); color: #c4b5fd;">
                                    {{ $link[0] }}
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="mx-8 my-8 h-px" style="background: rgba(139,92,246,0.2);"></div>

                <!-- Section: Detail Proyek -->
                <div class="px-8 pb-0">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-lg font-black text-white"
                             style="background: linear-gradient(135deg,#7c3aed,#6d28d9);">4</div>
                        <h2 class="text-lg font-black uppercase tracking-wider text-white">Deadline & Budget</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Deadline -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-purple-300 mb-2">Deadline <span class="text-red-400">*</span></label>
                            <input type="date" name="deadline" value="{{ old('deadline') }}"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   class="w-full px-4 py-3 rounded-xl text-white text-sm font-medium focus:outline-none transition"
                                   style="background: rgba(30,0,64,0.6); border: 1px solid rgba(139,92,246,0.3); color-scheme: dark;"
                                   onfocus="this.style.borderColor='rgba(139,92,246,0.7)'; this.style.boxShadow='0 0 20px rgba(124,58,237,0.25)'"
                                   onblur="this.style.borderColor='rgba(139,92,246,0.3)'; this.style.boxShadow='none'"
                                   required>
                            @error('deadline') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>

                        <!-- Budget -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-purple-300 mb-2">Estimasi Budget <span class="text-red-400">*</span></label>
                            <div class="space-y-2">
                                @foreach(['< Rp100.000','Rp100.000 - Rp500.000','Rp500.000 - Rp1.000.000','> Rp1.000.000'] as $budget)
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" name="budget" value="{{ $budget }}"
                                           class="sr-only peer"
                                           {{ old('budget') == $budget ? 'checked' : '' }}
                                           required>
                                    <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0 transition"
                                         style="border-color: rgba(139,92,246,0.5);">
                                        <div class="w-2 h-2 rounded-full opacity-0 peer-checked:opacity-100 transition"
                                             style="background: #8b5cf6;"></div>
                                    </div>
                                    <span class="text-sm font-semibold text-purple-300 group-hover:text-white transition">{{ $budget }}</span>
                                </label>
                                @endforeach
                            </div>
                            @error('budget') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="p-8">
                    <div class="rounded-2xl p-5 mb-6 flex items-start gap-4"
                         style="background: rgba(34,197,94,0.08); border: 1px solid rgba(34,197,94,0.2);">
                        <span class="text-2xl">💬</span>
                        <div>
                            <p class="text-sm font-bold text-green-300 mb-1">Akan diarahkan ke WhatsApp</p>
                            <p class="text-xs text-green-400">Setelah submit, kamu akan langsung diarahkan ke WhatsApp dengan pesan brief yang sudah terisi otomatis.</p>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-4 rounded-2xl font-black uppercase tracking-widest text-white text-base transition flex items-center justify-center gap-3"
                            style="background: linear-gradient(135deg, #7c3aed, #6d28d9); box-shadow: 0 0 40px rgba(124,58,237,0.5);"
                            onmouseover="this.style.boxShadow='0 0 60px rgba(139,92,246,0.7)'; this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.boxShadow='0 0 40px rgba(124,58,237,0.5)'; this.style.transform='translateY(0)'">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Contact Designer via WhatsApp
                    </button>

                    <p class="text-center text-xs text-purple-500 mt-4 font-semibold">
                        Dengan submit, kamu setuju untuk dihubungi oleh tim DesignFlow.
                    </p>
                </div>
            </form>

        </div>
    </div>

    <style>
        /* Radio pill active state */
        input[type="radio"].sr-only:checked + div {
            background: rgba(124,58,237,0.4) !important;
            border-color: rgba(139,92,246,0.8) !important;
            color: #fff !important;
            box-shadow: 0 0 20px rgba(124,58,237,0.3);
        }
        input[type="radio"].sr-only:checked + span {
            background: rgba(124,58,237,0.4) !important;
            border-color: rgba(139,92,246,0.8) !important;
            color: #fff !important;
        }
        /* Budget radio custom */
        input[type="radio"].sr-only:checked ~ div div:last-child,
        label:has(input[type="radio"]:checked) .budget-dot {
            opacity: 1;
        }
    </style>

    <script>
        function updateFileLabel() {
            const input = document.getElementById('ref-files');
            const label = document.getElementById('file-label');
            if (input.files && input.files.length > 0) {
                const names = Array.from(input.files).map(f => f.name).join(', ');
                label.textContent = '✓ ' + names;
                label.style.color = '#86efac';
            } else {
                label.textContent = 'Drag & drop atau klik untuk upload';
                label.style.color = '';
            }
        }

        // Budget radio visual feedback
        document.querySelectorAll('input[name="budget"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('input[name="budget"]').forEach(r => {
                    const dot = r.closest('label').querySelector('.w-2.h-2');
                    if (dot) dot.style.opacity = '0';
                });
                const dot = this.closest('label').querySelector('.w-2.h-2');
                if (dot) dot.style.opacity = '1';
            });
        });

        // Init budget dots
        document.querySelectorAll('input[name="budget"]:checked').forEach(r => {
            const dot = r.closest('label').querySelector('.w-2.h-2');
            if (dot) dot.style.opacity = '1';
        });
    </script>
</x-main-layout>
