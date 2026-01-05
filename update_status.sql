UPDATE pengajuan_cuti SET STATUS = 'Pending' WHERE STATUS = 'Ditolak';
UPDATE pengajuan_cuti SET STATUS = 'Pending' WHERE STATUS != 'Pending' AND STATUS != 'Disetujui';
