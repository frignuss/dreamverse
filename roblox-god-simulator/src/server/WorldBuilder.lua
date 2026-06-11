local Debris = game:GetService("Debris")
local Lighting = game:GetService("Lighting")
local TweenService = game:GetService("TweenService")

local WorldBuilder = {}

WorldBuilder.WorldFolderName = "GodlandsWorld"
WorldBuilder.SurfaceY = 2
WorldBuilder.IslandRadius = 56

local rng = Random.new(18052026)

local function clearWorld()
	local existingWorld = workspace:FindFirstChild(WorldBuilder.WorldFolderName)
	if existingWorld then
		existingWorld:Destroy()
	end

	local baseplate = workspace:FindFirstChild("Baseplate")
	if baseplate and baseplate:IsA("BasePart") then
		baseplate:Destroy()
	end
end

local function makeFolder(parent: Instance, name: string)
	local folder = Instance.new("Folder")
	folder.Name = name
	folder.Parent = parent
	return folder
end

local function getWorld()
	return workspace:FindFirstChild(WorldBuilder.WorldFolderName)
end

local function getOrCreateFolder(parent: Instance, name: string)
	local folder = parent:FindFirstChild(name)
	if folder and folder:IsA("Folder") then
		return folder
	end

	return makeFolder(parent, name)
end

local function makePart(parent: Instance, className: string, name: string, size: Vector3, cframe: CFrame, color: Color3, material: Enum.Material)
	local part = Instance.new(className)
	part.Name = name
	part.Size = size
	part.CFrame = cframe
	part.Color = color
	part.Material = material or Enum.Material.SmoothPlastic
	part.Anchored = true
	part.CanCollide = true
	part.TopSurface = Enum.SurfaceType.Smooth
	part.BottomSurface = Enum.SurfaceType.Smooth
	part.Parent = parent
	return part
end

local function makeBall(parent: Instance, name: string, size: Vector3, cframe: CFrame, color: Color3, material: Enum.Material)
	local ball = makePart(parent, "Part", name, size, cframe, color, material)
	ball.Shape = Enum.PartType.Ball
	return ball
end

local function makeLight(parent: Instance, color: Color3, range: number, brightness: number)
	local light = Instance.new("PointLight")
	light.Color = color
	light.Range = range
	light.Brightness = brightness
	light.Shadows = true
	light.Parent = parent
	return light
end

local function randomPoint(minRadius: number, maxRadius: number)
	local angle = rng:NextNumber(0, math.pi * 2)
	local radius = math.sqrt(rng:NextNumber(minRadius * minRadius, maxRadius * maxRadius))
	return Vector3.new(math.cos(angle) * radius, WorldBuilder.SurfaceY, math.sin(angle) * radius)
end

local function flatDistance(position: Vector3)
	return Vector3.new(position.X, 0, position.Z).Magnitude
end

function WorldBuilder.isInsideIsland(position: Vector3)
	return flatDistance(position) <= WorldBuilder.IslandRadius - 4
end

function WorldBuilder.clampToIsland(position: Vector3)
	local flat = Vector3.new(position.X, 0, position.Z)
	local distance = flat.Magnitude

	if distance > WorldBuilder.IslandRadius - 5 then
		flat = flat.Unit * (WorldBuilder.IslandRadius - 5)
	end

	return Vector3.new(flat.X, WorldBuilder.SurfaceY, flat.Z)
end

function WorldBuilder.getFolder(name: string)
	local world = getWorld()
	if not world then
		return nil
	end

	return world:FindFirstChild(name)
end

local function createTree(parent: Instance, position: Vector3)
	local tree = Instance.new("Model")
	tree.Name = "Tree"
	tree:SetAttribute("WorldObject", "Tree")
	tree.Parent = parent

	makePart(
		tree,
		"Part",
		"Trunk",
		Vector3.new(1.25, 6, 1.25),
		CFrame.new(position + Vector3.new(0, 3, 0)),
		Color3.fromRGB(119, 78, 44),
		Enum.Material.Wood
	)

	makeBall(
		tree,
		"Crown",
		Vector3.new(7.2, 7.2, 7.2),
		CFrame.new(position + Vector3.new(0, 7.2, 0)),
		Color3.fromRGB(48, 142, 78),
		Enum.Material.Grass
	)

	return tree
end

local function createRock(parent: Instance, position: Vector3, scale: number)
	local rock = makeBall(
		parent,
		"Rock",
		Vector3.new(3.4, 2.1, 2.8) * scale,
		CFrame.new(position + Vector3.new(0, 1.1 * scale, 0)) * CFrame.Angles(0, rng:NextNumber(0, math.pi), 0),
		Color3.fromRGB(108, 116, 114),
		Enum.Material.Slate
	)
	rock:SetAttribute("WorldObject", "Rock")
	return rock
end

local function createHut(parent: Instance, position: Vector3, rotation: number)
	local hut = Instance.new("Model")
	hut.Name = "Hut"
	hut:SetAttribute("WorldObject", "Hut")
	hut.Parent = parent

	local baseCFrame = CFrame.new(position) * CFrame.Angles(0, rotation, 0)

	makePart(
		hut,
		"Part",
		"Walls",
		Vector3.new(5.2, 4, 5.2),
		baseCFrame * CFrame.new(0, 2, 0),
		Color3.fromRGB(174, 126, 73),
		Enum.Material.WoodPlanks
	)

	makePart(
		hut,
		"WedgePart",
		"RoofA",
		Vector3.new(6.4, 3, 3.4),
		baseCFrame * CFrame.new(0, 4.4, -1.7),
		Color3.fromRGB(210, 158, 82),
		Enum.Material.Wood
	)

	makePart(
		hut,
		"WedgePart",
		"RoofB",
		Vector3.new(6.4, 3, 3.4),
		baseCFrame * CFrame.new(0, 4.4, 1.7) * CFrame.Angles(0, math.rad(180), 0),
		Color3.fromRGB(210, 158, 82),
		Enum.Material.Wood
	)

	return hut
end

function WorldBuilder.createFollower(position: Vector3, color: Color3?)
	local world = getWorld()
	if not world then
		return nil
	end

	local followers = getOrCreateFolder(world, "Followers")
	local clamped = WorldBuilder.clampToIsland(position)
	local follower = Instance.new("Model")
	follower.Name = "Follower"
	follower:SetAttribute("WorldObject", "Follower")
	follower:SetAttribute("Alive", true)
	follower:SetAttribute("Health", 100)
	follower:SetAttribute("Roaming", false)
	follower.Parent = followers

	local bodyColor = color or Color3.fromRGB(218, 166, 66)
	local body = makePart(
		follower,
		"Part",
		"Body",
		Vector3.new(1.25, 1.9, 1.25),
		CFrame.new(clamped + Vector3.new(0, 0.95, 0)),
		bodyColor,
		Enum.Material.SmoothPlastic
	)

	makeBall(
		follower,
		"Head",
		Vector3.new(1.05, 1.05, 1.05),
		CFrame.new(clamped + Vector3.new(0, 2.25, 0)),
		Color3.fromRGB(235, 199, 159),
		Enum.Material.SmoothPlastic
	)

	makePart(
		follower,
		"Part",
		"FaithOrb",
		Vector3.new(0.5, 0.5, 0.5),
		CFrame.new(clamped + Vector3.new(0, 3.15, 0)),
		Color3.fromRGB(255, 207, 82),
		Enum.Material.Neon
	).CanCollide = false

	follower.PrimaryPart = body
	return follower
end

function WorldBuilder.getFollowersInRadius(position: Vector3, radius: number)
	local result = {}
	local folder = WorldBuilder.getFolder("Followers")
	if not folder then
		return result
	end

	for _, model in folder:GetChildren() do
		if model:IsA("Model") and model:GetAttribute("Alive") == true then
			local pivot = model:GetPivot()
			if (Vector3.new(pivot.Position.X, 0, pivot.Position.Z) - Vector3.new(position.X, 0, position.Z)).Magnitude <= radius then
				table.insert(result, model)
			end
		end
	end

	return result
end

function WorldBuilder.killFollower(model: Model)
	if model:GetAttribute("Alive") ~= true then
		return
	end

	model:SetAttribute("Alive", false)

	for _, descendant in model:GetDescendants() do
		if descendant:IsA("BasePart") then
			descendant.Color = Color3.fromRGB(66, 66, 66)
			descendant.Material = Enum.Material.Slate
			descendant.Anchored = true
		end
	end

	Debris:AddItem(model, 3)
end

local function getObjectsInRadius(folderName: string, position: Vector3, radius: number)
	local objects = {}
	local folder = WorldBuilder.getFolder(folderName)
	if not folder then
		return objects
	end

	for _, object in folder:GetChildren() do
		local objectPosition
		if object:IsA("Model") then
			objectPosition = object:GetPivot().Position
		elseif object:IsA("BasePart") then
			objectPosition = object.Position
		end

		if objectPosition and (Vector3.new(objectPosition.X, 0, objectPosition.Z) - Vector3.new(position.X, 0, position.Z)).Magnitude <= radius then
			table.insert(objects, object)
		end
	end

	return objects
end

function WorldBuilder.damageNature(position: Vector3, radius: number)
	for _, object in getObjectsInRadius("Decor", position, radius) do
		if object:GetAttribute("WorldObject") == "Tree" or object.Name == "Tree" then
			object:Destroy()
		end
	end
end

function WorldBuilder.createScorch(position: Vector3, radius: number)
	local effects = WorldBuilder.getFolder("Effects")
	if not effects then
		return
	end

	local scorch = makePart(
		effects,
		"Part",
		"Scorch",
		Vector3.new(radius * 1.5, 0.08, radius * 1.5),
		CFrame.new(position.X, WorldBuilder.SurfaceY + 0.08, position.Z),
		Color3.fromRGB(44, 43, 37),
		Enum.Material.Slate
	)
	scorch.CanCollide = false
	scorch.Transparency = 0.08
	Debris:AddItem(scorch, 18)
end

function WorldBuilder.createCrater(position: Vector3, radius: number)
	local effects = WorldBuilder.getFolder("Effects")
	if not effects then
		return
	end

	local crater = makePart(
		effects,
		"Part",
		"Crater",
		Vector3.new(radius * 2, 0.18, radius * 2),
		CFrame.new(position.X, WorldBuilder.SurfaceY + 0.12, position.Z),
		Color3.fromRGB(58, 48, 43),
		Enum.Material.Slate
	)
	crater.CanCollide = false
	crater.Transparency = 0.02
	Debris:AddItem(crater, 28)
end

function WorldBuilder.createLightning(position: Vector3)
	local effects = WorldBuilder.getFolder("Effects")
	if not effects then
		return
	end

	local bolt = makePart(
		effects,
		"Part",
		"LightningBolt",
		Vector3.new(0.5, 72, 0.5),
		CFrame.new(position.X, WorldBuilder.SurfaceY + 36, position.Z),
		Color3.fromRGB(255, 235, 113),
		Enum.Material.Neon
	)
	bolt.CanCollide = false
	makeLight(bolt, Color3.fromRGB(255, 220, 90), 34, 5)
	Debris:AddItem(bolt, 0.35)

	for index = 1, 4 do
		local branch = makePart(
			effects,
			"Part",
			"LightningBranch",
			Vector3.new(0.25, 18, 0.25),
			CFrame.new(position.X, WorldBuilder.SurfaceY + 30 - index * 5, position.Z)
				* CFrame.Angles(rng:NextNumber(-0.9, 0.9), rng:NextNumber(0, math.pi), rng:NextNumber(-0.9, 0.9)),
			Color3.fromRGB(255, 248, 184),
			Enum.Material.Neon
		)
		branch.CanCollide = false
		Debris:AddItem(branch, 0.28)
	end
end

function WorldBuilder.createRain(position: Vector3)
	local effects = WorldBuilder.getFolder("Effects")
	local decor = WorldBuilder.getFolder("Decor")
	if not effects or not decor then
		return
	end

	local cloud = makePart(
		effects,
		"Part",
		"RainCloud",
		Vector3.new(22, 3, 14),
		CFrame.new(position.X, WorldBuilder.SurfaceY + 38, position.Z),
		Color3.fromRGB(185, 198, 204),
		Enum.Material.SmoothPlastic
	)
	cloud.CanCollide = false
	cloud.Transparency = 0.12
	Debris:AddItem(cloud, 4.5)

	for _ = 1, 34 do
		local offset = Vector3.new(rng:NextNumber(-12, 12), 0, rng:NextNumber(-8, 8))
		local drop = makePart(
			effects,
			"Part",
			"RainDrop",
			Vector3.new(0.22, 6, 0.22),
			CFrame.new(position + offset + Vector3.new(0, 20, 0)),
			Color3.fromRGB(113, 184, 255),
			Enum.Material.Neon
		)
		drop.CanCollide = false

		local tween = TweenService:Create(
			drop,
			TweenInfo.new(rng:NextNumber(0.45, 0.75), Enum.EasingStyle.Linear),
			{ Position = Vector3.new(drop.Position.X, WorldBuilder.SurfaceY + 1, drop.Position.Z) }
		)
		tween:Play()
		Debris:AddItem(drop, 1)
	end

	for _ = 1, 3 do
		local spawnPosition = WorldBuilder.clampToIsland(position + Vector3.new(rng:NextNumber(-12, 12), 0, rng:NextNumber(-12, 12)))
		createTree(decor, spawnPosition)
	end
end

function WorldBuilder.createMeteor(position: Vector3)
	local effects = WorldBuilder.getFolder("Effects")
	if not effects then
		return
	end

	local meteor = makeBall(
		effects,
		"Meteor",
		Vector3.new(5.5, 5.5, 5.5),
		CFrame.new(position.X - 28, WorldBuilder.SurfaceY + 78, position.Z - 22),
		Color3.fromRGB(236, 86, 56),
		Enum.Material.Neon
	)
	meteor.CanCollide = false
	makeLight(meteor, Color3.fromRGB(255, 111, 62), 28, 4)

	local tween = TweenService:Create(
		meteor,
		TweenInfo.new(0.65, Enum.EasingStyle.Quad, Enum.EasingDirection.In),
		{ Position = Vector3.new(position.X, WorldBuilder.SurfaceY + 4, position.Z) }
	)
	tween:Play()

	tween.Completed:Connect(function()
		local blast = makeBall(
			effects,
			"MeteorBlast",
			Vector3.new(3, 3, 3),
			CFrame.new(position.X, WorldBuilder.SurfaceY + 3, position.Z),
			Color3.fromRGB(255, 179, 80),
			Enum.Material.Neon
		)
		blast.CanCollide = false
		makeLight(blast, Color3.fromRGB(255, 125, 70), 48, 6)

		TweenService:Create(
			blast,
			TweenInfo.new(0.45, Enum.EasingStyle.Quad, Enum.EasingDirection.Out),
			{ Size = Vector3.new(32, 32, 32), Transparency = 1 }
		):Play()

		Debris:AddItem(blast, 0.5)
		meteor:Destroy()
	end)
end

local function createTerrain(parent: Instance)
	local terrain = makeFolder(parent, "Terrain")

	makePart(
		terrain,
		"Part",
		"DeepOcean",
		Vector3.new(320, 1, 320),
		CFrame.new(0, -3, 0),
		Color3.fromRGB(50, 111, 153),
		Enum.Material.SmoothPlastic
	)

	local ocean = makePart(
		terrain,
		"Part",
		"OceanSurface",
		Vector3.new(260, 0.35, 260),
		CFrame.new(0, -1.7, 0),
		Color3.fromRGB(78, 157, 196),
		Enum.Material.SmoothPlastic
	)
	ocean.Transparency = 0.12
	ocean.CanCollide = false

	local islandShadow = makePart(
		terrain,
		"Part",
		"IslandShadow",
		Vector3.new(120, 1.4, 120),
		CFrame.new(0, WorldBuilder.SurfaceY - 2.3, 0),
		Color3.fromRGB(117, 82, 51),
		Enum.Material.Slate
	)
	islandShadow.Shape = Enum.PartType.Cylinder

	local beach = makePart(
		terrain,
		"Part",
		"Beach",
		Vector3.new(112, 0.55, 112),
		CFrame.new(0, WorldBuilder.SurfaceY - 0.24, 0),
		Color3.fromRGB(214, 190, 132),
		Enum.Material.Sand
	)
	beach.Shape = Enum.PartType.Cylinder

	local core = makePart(
		terrain,
		"Part",
		"CoreGrass",
		Vector3.new(96, 0.65, 96),
		CFrame.new(0, WorldBuilder.SurfaceY + 0.02, 0),
		Color3.fromRGB(75, 159, 86),
		Enum.Material.Grass
	)
	core.Shape = Enum.PartType.Cylinder

	local cellSize = 8
	for x = -7, 7 do
		for z = -7, 7 do
			local center = Vector3.new(x * cellSize, 0, z * cellSize)
			local edgeNoise = rng:NextNumber(-4.5, 4.5)
			if center.Magnitude <= WorldBuilder.IslandRadius - 4 + edgeNoise then
				local edgeAmount = math.clamp(center.Magnitude / WorldBuilder.IslandRadius, 0, 1)
				local grassColor = Color3.fromRGB(
					math.floor(65 + edgeAmount * 28),
					math.floor(157 - edgeAmount * 24),
					math.floor(83 - edgeAmount * 18)
				)

				makePart(
					terrain,
					"Part",
					"GrassTile",
					Vector3.new(cellSize + 0.08, 0.28, cellSize + 0.08),
					CFrame.new(center.X, WorldBuilder.SurfaceY + 0.42, center.Z),
					grassColor,
					Enum.Material.Grass
				)
			end
		end
	end
end

local function createVillage(parent: Instance)
	local village = makeFolder(parent, "Village")

	makePart(
		village,
		"Part",
		"ShrineBase",
		Vector3.new(18, 1, 18),
		CFrame.new(0, WorldBuilder.SurfaceY + 0.55, 0),
		Color3.fromRGB(221, 214, 180),
		Enum.Material.Marble
	)

	local shrine = makePart(
		village,
		"Part",
		"ShrineCore",
		Vector3.new(3.8, 11, 3.8),
		CFrame.new(0, WorldBuilder.SurfaceY + 6.1, 0),
		Color3.fromRGB(238, 232, 204),
		Enum.Material.Marble
	)

	makeLight(shrine, Color3.fromRGB(255, 210, 96), 26, 1.5)

	local glow = makePart(
		village,
		"Part",
		"ShrineGlow",
		Vector3.new(7, 0.5, 7),
		CFrame.new(0, WorldBuilder.SurfaceY + 12.1, 0),
		Color3.fromRGB(255, 212, 92),
		Enum.Material.Neon
	)
	glow.CanCollide = false

	local hutPositions = {
		Vector3.new(-18, WorldBuilder.SurfaceY, -15),
		Vector3.new(18, WorldBuilder.SurfaceY, -13),
		Vector3.new(-14, WorldBuilder.SurfaceY, 19),
		Vector3.new(18, WorldBuilder.SurfaceY, 17),
		Vector3.new(0, WorldBuilder.SurfaceY, -28),
	}

	for index, position in hutPositions do
		createHut(village, position, math.rad(index * 33))
	end
end

local function configureLighting()
	Lighting.ClockTime = 14.15
	Lighting.Brightness = 2.4
	Lighting.Ambient = Color3.fromRGB(108, 119, 124)
	Lighting.OutdoorAmbient = Color3.fromRGB(146, 161, 168)
	Lighting.FogColor = Color3.fromRGB(185, 216, 225)
	Lighting.FogEnd = 500

	local atmosphere = Lighting:FindFirstChild("GodlandsAtmosphere")
	if not atmosphere then
		atmosphere = Instance.new("Atmosphere")
		atmosphere.Name = "GodlandsAtmosphere"
		atmosphere.Parent = Lighting
	end

	atmosphere.Density = 0.18
	atmosphere.Offset = 0.1
	atmosphere.Color = Color3.fromRGB(211, 232, 225)
	atmosphere.Decay = Color3.fromRGB(126, 146, 162)
	atmosphere.Glare = 0.05
	atmosphere.Haze = 0.55
end

function WorldBuilder.build()
	clearWorld()
	configureLighting()

	local world = makeFolder(workspace, WorldBuilder.WorldFolderName)
	makeFolder(world, "Decor")
	makeFolder(world, "Followers")
	makeFolder(world, "Effects")

	local target = makePart(
		world,
		"Part",
		"CameraTarget",
		Vector3.new(2, 2, 2),
		CFrame.new(0, WorldBuilder.SurfaceY + 6, 0),
		Color3.fromRGB(255, 255, 255),
		Enum.Material.SmoothPlastic
	)
	target.Transparency = 1
	target.CanCollide = false

	createTerrain(world)
	createVillage(world)

	local decor = WorldBuilder.getFolder("Decor")
	local followers = WorldBuilder.getFolder("Followers")
	if decor then
		for _ = 1, 34 do
			createTree(decor, randomPoint(25, 51))
		end

		for _ = 1, 22 do
			createRock(decor, randomPoint(19, 52), rng:NextNumber(0.65, 1.35))
		end
	end

	if followers then
		for index = 1, 18 do
			local angle = (math.pi * 2 / 18) * index
			local radius = 11 + (index % 4) * 3.2
			local position = Vector3.new(math.cos(angle) * radius, WorldBuilder.SurfaceY, math.sin(angle) * radius)
			local color
			if index % 3 == 0 then
				color = Color3.fromRGB(82, 142, 213)
			elseif index % 3 == 1 then
				color = Color3.fromRGB(219, 167, 65)
			else
				color = Color3.fromRGB(129, 191, 103)
			end
			WorldBuilder.createFollower(position, color)
		end
	end

	print("[Godlands] World built")
end

return WorldBuilder
