package handlers

import (
	"fmt"
	"retur-system/models"
	"retur-system/services"
)

func InputRetur() {

	var r models.Retur

	fmt.Print("ID Retur: ")
	fmt.Scan(&r.ID)

	fmt.Print("Nama Sales: ")
	fmt.Scan(&r.Sales)

	fmt.Print("Nama Produk: ")
	fmt.Scan(&r.Produk)

	fmt.Print("Jumlah Retur: ")
	fmt.Scan(&r.Jumlah)

	services.TambahRetur(r)

	fmt.Println("Data berhasil ditambahkan")
}
