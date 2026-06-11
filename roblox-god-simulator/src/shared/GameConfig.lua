local GameConfig = {
	Name = "Godlands: Civilization Sandbox",
	Version = "0.0.1",
	StartingFaith = 250,
	StartingPopulation = 18,
	StartingEra = "Dawn",
	World = {
		SurfaceY = 2,
		IslandRadius = 56,
	},
	Camera = {
		Target = Vector3.new(0, 8, 0),
		Distance = 104,
		MinDistance = 58,
		MaxDistance = 148,
		Elevation = math.rad(52),
		Yaw = math.rad(45),
	},
	Powers = {
		{
			Id = "life",
			Label = "Life",
			KeyCode = Enum.KeyCode.One,
			Cost = 20,
			Cooldown = 0.65,
			Radius = 7,
			Accent = Color3.fromRGB(105, 214, 132),
		},
		{
			Id = "lightning",
			Label = "Lightning",
			KeyCode = Enum.KeyCode.Two,
			Cost = 35,
			Cooldown = 1.2,
			Radius = 8,
			Accent = Color3.fromRGB(255, 207, 73),
		},
		{
			Id = "rain",
			Label = "Rain",
			KeyCode = Enum.KeyCode.Three,
			Cost = 28,
			Cooldown = 2,
			Radius = 13,
			Accent = Color3.fromRGB(87, 171, 255),
		},
		{
			Id = "meteor",
			Label = "Meteor",
			KeyCode = Enum.KeyCode.Four,
			Cost = 80,
			Cooldown = 4,
			Radius = 15,
			Accent = Color3.fromRGB(241, 91, 76),
		},
	},
}

return GameConfig
