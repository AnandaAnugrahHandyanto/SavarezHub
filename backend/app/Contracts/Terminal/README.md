# Terminal Contracts

## Tujuan
Manages session lifecycle and input/output streaming contracts.

## Tanggung Jawab
Menyediakan antarmuka standar untuk integrasi layanan dalam domain Terminal.

## Implementor
Implementasi beton (concrete classes) akan berada di lapisan Infrastructure.

## Konsumen
Layanan (Services) dan Use Cases di lapisan Application.

## Lifecycle
Kontrak ini tetap stabil selama antarmuka bisnis tidak berubah; akan dievolusi menggunakan versioning jika diperlukan.

